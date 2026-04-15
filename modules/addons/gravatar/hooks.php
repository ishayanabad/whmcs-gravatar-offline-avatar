<?php

use WHMCS\Database\Capsule;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function gravatar_get_settings() {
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

    $defaultAvatarUrl = '/' . ltrim($defaultAvatarPath, '/');

    return [
        'enabled' => ($gravatarEnabled == 'on'),
        'areas'   => $activeAreas,
        'defaultUrl' => $defaultAvatarUrl
    ];
}

function gravatar_generate_js($defaultUrl, $isGravatarEnabled) {
    $jsonUrl = json_encode($defaultUrl);
    if (!$isGravatarEnabled) {
        return <<<HTML
<script>
(function(){
    var defaultAvatar = {$jsonUrl};
    function replaceAvatars(){
        var avatars = document.querySelectorAll('img[src*="gravatar.com/avatar/"]');
        for(var i=0;i<avatars.length;i++){
            avatars[i].src = defaultAvatar;
        }
    }
    replaceAvatars();
    var observer = new MutationObserver(function(mutations){
        for(var i=0;i<mutations.length;i++){
            var addedNodes = mutations[i].addedNodes;
            for(var j=0;j<addedNodes.length;j++){
                var node = addedNodes[j];
                if(node.nodeType === 1){
                    if(node.tagName === 'IMG' && node.src.indexOf('gravatar.com/avatar/') > -1){
                        node.src = defaultAvatar;
                    }
                    var nested = node.querySelectorAll('img[src*="gravatar.com/avatar/"]');
                    for(var k=0;k<nested.length;k++){
                        nested[k].src = defaultAvatar;
                    }
                }
            }
        }
    });
    observer.observe(document.body,{childList:true,subtree:true});
})();
</script>
HTML;
    } else {
        $encodedUrl = urlencode($defaultUrl);
        return <<<HTML
<script>
(function(){
    var avatars = document.querySelectorAll('img[src*="gravatar.com/avatar/"]');
    for(var i=0;i<avatars.length;i++){
        var img = avatars[i];
        if(img.src.indexOf('d=') === -1){
            img.src = img.src + (img.src.indexOf('?')>-1?'&':'?') + 'd={$encodedUrl}';
        }
    }
})();
</script>
HTML;
    }
}

add_hook('ClientAreaFooterOutput', 1, function($vars) {
    $settings = gravatar_get_settings();
    if (in_array($settings['areas'], ['Client Area', 'Both Areas'])) {
        return gravatar_generate_js($settings['defaultUrl'], $settings['enabled']);
    }
    return '';
});

add_hook('AdminAreaFooterOutput', 1, function($vars) {
    $settings = gravatar_get_settings();
    if (in_array($settings['areas'], ['Admin Area', 'Both Areas'])) {
        return gravatar_generate_js($settings['defaultUrl'], $settings['enabled']);
    }
    return '';
});