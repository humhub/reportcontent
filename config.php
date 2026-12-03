<?php

use humhub\commands\IntegrityController;
use humhub\components\ActiveRecord;
use humhub\components\VueExtensions;
use humhub\modules\admin\widgets\AdminMenu;
use humhub\modules\comment\models\Comment;
use humhub\modules\content\models\Content;
use humhub\modules\content\widgets\WallEntryControls;
use humhub\modules\post\models\Post;
use humhub\modules\reportcontent\Events;
use humhub\modules\space\widgets\HeaderControlsMenu;

return [
    'id' => 'reportcontent',
    'class' => 'humhub\modules\reportcontent\Module',
    'namespace' => 'humhub\modules\reportcontent',
    'events' => [
        [WallEntryControls::class, WallEntryControls::EVENT_INIT, [Events::class, 'onWallEntryControlsInit']],
        [VueExtensions::class, VueExtensions::EVENT_REGISTER, [Events::class, 'onVueExtensionsRegister']],
        [AdminMenu::class, AdminMenu::EVENT_INIT, [Events::class, 'onAdminMenuInit']],
        [HeaderControlsMenu::class, HeaderControlsMenu::EVENT_INIT, [Events::class, 'onSpaceAdminMenuInit']],
        [IntegrityController::class, IntegrityController::EVENT_ON_RUN, [Events::class, 'onIntegrityCheck']],
        [Post::class, ActiveRecord::EVENT_APPEND_RULES, [Events::class, 'onPostAppendRules']],
        [Post::class, ActiveRecord::EVENT_AFTER_INSERT, [Events::class, 'onPostAfterSave']],
        [Post::class, ActiveRecord::EVENT_AFTER_UPDATE, [Events::class, 'onPostAfterSave']],
        [Comment::class, ActiveRecord::EVENT_APPEND_RULES, [Events::class, 'onCommentAppendRules']],
        [Comment::class, ActiveRecord::EVENT_AFTER_INSERT, [Events::class, 'onCommentAfterSave']],
        [Comment::class, ActiveRecord::EVENT_AFTER_UPDATE, [Events::class, 'onCommentAfterSave']],
        [Content::class, Content::EVENT_BEFORE_DELETE, [Events::class, 'onContentBeforeDelete']],
    ],
];
