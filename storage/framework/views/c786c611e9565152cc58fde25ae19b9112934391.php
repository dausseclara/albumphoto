<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type = "text/css" href="<?php echo e(asset("css/style.css")); ?>"/>
</head>
<body>
    <nav> 
        <a href="<?php echo e(route('index')); ?>"> Index </a>
    </nav>
    <?php echo $__env->yieldContent("content"); ?>
    
</body>
</html><?php /**PATH /Applications/MAMP/htdocs/MMI2/albumphoto/resources/views/app.blade.php ENDPATH**/ ?>