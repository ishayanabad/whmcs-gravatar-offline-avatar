<?php

use WHMCS\Database\Capsule;
use WHMCS\Config\Setting;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function gravatar_config()
{
    return [
        'name'        => 'Gravatar Management',
        'description' => 'Enable or disable the Gravatar service and set the default image',
        'version'     => '1.0',
        'author'      => 'Shayan Abad',
        'fields'      => [
            'gravatarEnabled' => [
                'FriendlyName' => 'Enable Gravatar',
                'Type'         => 'yesno',
                'Description'  => 'If enabled, the avatar will be fetched from Gravatar.'
            ],
            'activeAreas' => [
                'FriendlyName' => 'Active Areas',
                'Type'         => 'dropdown',
                'Options'      => 'Client Area,Admin Panel,Both Areas',
                'Default'      => 'Client Area',
                'Description'  => 'Select in which areas the module should be active.'
            ],
            'defaultAvatarPath' => [
                'FriendlyName' => 'Default Image Path',
                'Type'         => 'text',
                'Size'         => '60',
                'Default'      => 'modules/addons/gravatar/default.png',
                'Description'  => '(Without a leading /). Example: modules/addons/gravatar/default.png'
            ]
        ]
    ];
}

function gravatar_activate()
{
    $defaults = [
        'gravatarEnabled' => 'on',
        'activeAreas'     => 'Client Area',
        'defaultAvatarPath' => 'modules/addons/gravatar/default.png'
    ];
    foreach ($defaults as $setting => $value) {
        $exists = Capsule::table('tbladdonmodules')
            ->where('module', 'gravatar')
            ->where('setting', $setting)
            ->exists();
        if (!$exists) {
            Capsule::table('tbladdonmodules')->insert([
                'module'  => 'gravatar',
                'setting' => $setting,
                'value'   => $value
            ]);
        }
    }
    return ['status' => 'success', 'description' => 'Gravatar Management module activated successfully.'];
}

function gravatar_deactivate()
{
    return ['status' => 'success', 'description' => 'Gravatar Management module deactivated.'];
}

function gravatar_output($vars)
{
    $modulelink = $vars['modulelink'];

    $gravatarEnabled = Capsule::table('tbladdonmodules')
        ->where('module', 'gravatar')
        ->where('setting', 'gravatarEnabled')
        ->value('value');
    if (is_null($gravatarEnabled)) {
        $gravatarEnabled = 'on';
    }

    $activeAreas = Capsule::table('tbladdonmodules')
        ->where('module', 'gravatar')
        ->where('setting', 'activeAreas')
        ->value('value');
    if (is_null($activeAreas)) {
        $activeAreas = 'Client Area';
    }

    $defaultAvatarPath = Capsule::table('tbladdonmodules')
        ->where('module', 'gravatar')
        ->where('setting', 'defaultAvatarPath')
        ->value('value');
    if (is_null($defaultAvatarPath)) {
        $defaultAvatarPath = 'modules/addons/gravatar/default.png';
    }

    if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'save') {
        $newEnabled = isset($_POST['gravatarEnabled']) ? 'on' : '';
        $newAreas   = isset($_POST['activeAreas']) ? $_POST['activeAreas'] : 'Client Area';
        $newPath    = isset($_POST['defaultAvatarPath']) ? trim($_POST['defaultAvatarPath']) : 'modules/addons/gravatar/default.png';

        $settingsToUpdate = [
            'gravatarEnabled'   => $newEnabled,
            'activeAreas'       => $newAreas,
            'defaultAvatarPath' => $newPath
        ];

        foreach ($settingsToUpdate as $setting => $value) {
            Capsule::table('tbladdonmodules')
                ->updateOrInsert(
                    ['module' => 'gravatar', 'setting' => $setting],
                    ['value' => $value]
                );
        }

        Capsule::connection()->getPdo()->exec('DELETE FROM tblconfiguration WHERE setting LIKE "gravatar_%"');

        logActivity('Gravatar module settings saved.');
        header('Location: ' . $modulelink . '&saved=1');
        exit;
    }

    $checked = ($gravatarEnabled == 'on') ? 'checked' : '';
    $areaOptions = ['Client Area', 'Admin Panel', 'Both Areas'];
    $selectHtml = '<select name="activeAreas" class="form-control" style="width:auto;">';
    foreach ($areaOptions as $opt) {
        $selected = ($activeAreas == $opt) ? 'selected' : '';
        $selectHtml .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
    }
    $selectHtml .= '</select>';

    echo <<<HTML
<h2>Gravatar Settings</h2>
<form method="post" action="{$modulelink}&action=save">
    <table class="form" width="100%" border="0" cellspacing="2" cellpadding="3">
        <tr>
            <td width="15%" class="fieldlabel">Gravatar Activation</td>
            <td class="fieldarea">
                <input type="checkbox" name="gravatarEnabled" value="on" {$checked} /> Use Gravatar images
            </td>
        </tr>
        <tr>
            <td class="fieldlabel">Active Areas</td>
            <td class="fieldarea">
                {$selectHtml}
                <br /><small>Select which areas the module should run in.</small>
            </td>
        </tr>
        <tr>
            <td class="fieldlabel">Default Image Path</td>
            <td class="fieldarea">
                <input type="text" name="defaultAvatarPath" value="{$defaultAvatarPath}" size="50" />
                <br /><small>Path relative to WHMCS root (without leading /).</small>
            </td>
        </tr>
    </table>
    <p align="center"><input type="submit" value="Save Changes" class="btn btn-primary" /></p>
</form>
HTML;
}