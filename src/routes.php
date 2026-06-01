<?php

return [
    '~^articles/(\d+)$~' => [\MyProject\Controllers\ArticlesController::class, 'show'],
    '~^$~' => [\MyProject\Controllers\MainController::class, 'main'],
    '~^about-me$~' => [\MyProject\Controllers\MainController::class, 'aboutMe'],
    '~^hello/(.*)$~' => [\MyProject\Controllers\MainController::class, 'sayHello'],
    '~^bye/(.*)$~' => [\MyProject\Controllers\MainController::class, 'sayBye'],
];