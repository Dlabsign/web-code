<?php

namespace app\assets;

use yii\web\AssetBundle;

class CodemirrorAsset extends AssetBundle
{
    public $sourcePath = '@npm/codemirror'; // ini otomatis baca dari node_modules
    public $css = [
        'lib/codemirror.css',
        'theme/monokai.css',
    ];
    public $js = [
        'lib/codemirror.js',
        'mode/javascript/javascript.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}
