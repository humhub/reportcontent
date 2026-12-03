import { getConfig, i18n, modal, registerMenuEntry, url } from '@humhub/vue';

/**
 * Adds the "Report" entry to the `⋮` menu of every comment (menu id `comment.controls`).
 *
 * The bundle is on every page with comments (`Events::onVueExtensionsRegister()`); the menu loads the
 * label's translations before it shows the entry. The report form itself is still the server-rendered modal of `ReportController::actionIndex()`.
 */
registerMenuEntry('comment.controls', {
    id: 'report',
    label: () => i18n.t('ReportcontentModule.base', 'Report'),
    i18nCategories: ['ReportcontentModule.base'],
    icon: 'flag',
    sortOrder: 1000,
    condition: ({ comment }) => {
        const author = comment.author || comment.createdBy;
        const user = getConfig('user');

        return user.isGuest !== true && !!author && author.guid !== user.guid;
    },
    onClick: ({ comment }) => {
        modal.load(url('reportcontent/report', { contentId: comment.contentId, commentId: comment.id }));
    },
});
