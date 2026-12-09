/*!
 * AUTO-GENERATED FILE — do not edit.
 * Compiled from reportcontent/vue/ via `grunt build-vue --module=reportcontent`.
 * See docs/develop/ui-js-vuejs-build.md
 */import{registerMenuEntry as r,modal as n,url as i,getConfig as d,i18n as u}from"@humhub/vue";r("comment.controls",{id:"report",label:()=>u.t("ReportcontentModule.base","Report"),i18nCategories:["ReportcontentModule.base"],icon:"flag",sortOrder:1e3,condition:({comment:t})=>{const e=t.author||t.createdBy,o=d("user");return o.isGuest!==!0&&!!e&&e.guid!==o.guid},onClick:({comment:t})=>{n.load(i("reportcontent/report",{contentId:t.contentId,commentId:t.id}))}});
//# sourceMappingURL=humhub.reportcontent.vue.js.map
