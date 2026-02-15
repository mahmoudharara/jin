import i18n from "@/core/plugins/vue-i18n";

export default [
    {
        text: i18n.t('notification_text'),
        value: 'title'
    },
    {
        text: i18n.t('read_timestamp'),
        value: 'diff_read_at'
    },
    {
        text: i18n.t('notification_timestamp'),
        value: 'diff_created_at'
    }
]