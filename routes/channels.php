<?php

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


/*
 من ذكر الله هابه كل شيئ
ومن لم يذكر الله أخافه الله من كل شيئ


من يتجاهل الاساءة ليس عاجزاً عن ردها
ولكنه عرف قدر  المسيئ فتجاهله
وعرف قدر نفسه فارتقى بها عن كل ما لا يليق


توفي الطفل الفلسطيني محمد مجدي وهبة ابن مخيم نهر البارد المستشفيات رفضت اجراء عمليته بسبب عدم توفر المال للعملية .

رفض استقبالك أهل الأرض فاستقبلك أهل السماء

 */