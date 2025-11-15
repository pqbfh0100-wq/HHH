<?php
/*
channel : @DEV_AHVAZ ♨️
*/
include 'jdf.php';
define ('API_KEY','8322006105:AAF2wdtppuHDJ4u1MzX9VIyCr5Qhq6VtIkk'); //توکن
$admin = 7543403052;  //ایدی
$bot_id = 'ALUWBOTALUWBOT';  //معرف البوت
$channel = 'c3d3d'; //معرف القنات
function bot($method,$datas=[]){
    $url = "https://api.telegram.org/bot".API_KEY."/".$method;
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
    $res = curl_exec($ch);
    if(curl_error($ch)){
        var_dump(curl_error($ch));
    }else{
        return json_decode($res);
    }
}
function SendMessage($chat_id, $text, $key){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$text,
'reply_markup'=> $key,
]);
}
function sendphoto($chat_id, $photo, $caption){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>$photo,
'caption'=>$caption,
 ]);
 }
 function Forward($chat_id,$from_id,$massege_id){
    bot('ForwardMessage',[
    'chat_id'=>$chat_id,
    'from_chat_id'=>$from_id,
    'message_id'=>$massege_id
    ]);
}
# @O0OCC
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$text = $message->text;
$chat_id = $message->chat->id;
$from_id = $message->from->id;
$first_name = $message->from->first_name;
$message_id2 = $update->callback_query->message->message_id;
$chatid = $update->callback_query->message->chat->id;
$data = $update->callback_query->data;
$message_id = $update->message->message_id;
$zir = file_get_contents('data/'.$from_id.'/zir.txt');
$members = file_get_contents('members.txt');
$memlist = explode("\n", $members);
$truechannel = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY."/getChatMember?chat_id=@$channel&user_id=".$chat_id));
$tch = $truechannel->result->status;
$sh = '2'; $sh1 = '4'; $sh2 = '3'; $sh3 = '6'; $sh4 = '1'; $sh5 = '7'; $sh6 = '5'; $date = date('w');
$az = array("0","1","2","3","4","5","6");
$be = array($sh,$sh1,$sh2,$sh3,$sh4,$sh5,$sh6);
$nafar = str_replace($az,$be,$date);
$nafar2 = $nafar + 1;
# Source By: @O0OCC
$button_official = json_encode(['keyboard'=>[[['text' => '💭 الحصول على الصورة وعدد النصوص المرسلة إلى الحساب المستهدف'],['text' => '📲 احصل على اسم جهات اتصال الدردشة مع الحساب المستهدف']],[['text' => '👥عدد اعضا ضفتهم'],['text' => '📑رابط الدعوه']]],'resize_keyboard'=>true]);
$button_start = json_encode(['inline_keyboard'=>[[['text' => 'ابدا','callback_data' => 'start']]]]);
$button_baner = json_encode(['inline_keyboard'=>[[['text' => 'رابط الدعوه','callback_data' => 'baner']]]]);
$button_admin = json_encode(['keyboard' =>[[['text' => 'الاحصائيات الروبوت']],[['text' => 'همگانی'],['text' => 'اذعه توجیه']],[['text' => 'إرسال رسالة نظام الرسائل العامة']]],'resize_keyboard'=>true]);
$button_back_admin = json_encode(['keyboard' =>[[['text' => 'عودة']]],'resize_keyboard'=>true]);
# Source By: @GoldSudo
if($text == '/start'){
	if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
		SendMessage($chat_id,"مرحبا ‌ ‍$first_name عزیزي 🌹\n
💢 لتفعیل البوت 

علیک اشتراک فی قنات 👇
👉 @$channel @$channel
👉 @$channel @$channel",json_encode(['inline_keyboard'=>[[['text'=>'لقد انضممت!','callback_data'=>'join']]]]));
	}else{
	SendMessage($chat_id,"مرحبا بک ‌ $first_name عزیزي 🌹\n
فی بوت تهکیر تلگرام(غیر القانونی)🌹
الاول عل تلجرام1⃣
💯 مهم : رجا اقرا کل معلومات حتی تفهم ماذا یفعل البوت💓و ماذا تفعل لتشغیله❤️

 انقر فوق زر البداية لبدء👇",$button_start);
	}
if(!in_array($from_id,$memlist)){
	mkdir("data/$from_id");
	$newmem = file_get_contents('members.txt');
	$newmem .= $from_id . "\n";
	file_put_contents('members.txt',$newmem);
	file_put_contents('data/'.$from_id.'/zir.txt','0');
}}
elseif(strpos($text, '/start') !== false ){
	$newid = str_replace("/start ", "", $text);
	if($from_id == $newid){
		if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
		SendMessage($chat_id,"مرحبا ‌ ‍$first_name عزیزي 🌹\n
💢 لتفعیل البوت 

علیک اشتراک فی قنات 👇
👉 @$channel @$channel
👉 @$channel @$channel",json_encode(['inline_keyboard'=>[[['text'=>'Joined!','callback_data'=>'join']]]]));
	}else{
		SendMessage($chat_id,"مرحبا بک ‌ $first_name عزیزي 🌹\n
فی بوت تهکیر تلگرام(غیر القانوني)🌹
الاول عل تلجرام1⃣
💯 مهم : رجا اقرا کل معلومات حتی تفهم ماذا یفعل البوت💓و ماذا تفعل لتشغیله❤️

 انقر فوق زر البداية لبدء👇",$button_start);
	}}
	elseif(strpos($members, "$from_id") !== false){
		if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
		SendMessage($chat_id,"مرحبا ‌ ‍$first_name عزیزي 🌹\n
💢 لتفعیل البوت 

علیک اشتراک فی قنات 👇
👉 @$channel @$channel
👉 @$channel @$channel",json_encode(['inline_keyboard'=>[[['text'=>'Joined!','callback_data'=>'join']]]]));
	}else{
		SendMessage($chat_id,"مرحبا بک ‌ $first_name عزیزي 🌹\n
فی بوت تهکیر تلگرام(غیر القانوني)🌹
الاول عل تلجرام1⃣
💯 مهم : رجا اقرا کل معلومات حتی تفهم ماذا یفعل البوت💓و ماذا تفعل لتشغیله❤️

 انقر فوق زر البداية لبدء👇",$button_start);
	}}
	else{
		if($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
		SendMessage($chat_id,"مرحبا ‌ ‍$first_name عزیزي 🌹\n
💢 لتفعیل البوت 

علیک اشتراک فی قنات 👇
👉 @$channel @$channel
👉 @$channel @$channel",json_encode(['inline_keyboard'=>[[['text'=>'Joined!','callback_data'=>'join']]]]));
	}else{
		SendMessage($chat_id,"مرحبا بک ‌ $first_name عزیزي 🌹\n
فی بوت تهکیر تلگرام(غیر القانونی)🌺🌹
الاول عل تلجرام1⃣
💯 مهم : رجا اقرا کل معلومات حتی تفهم ماذا یفعل البوت💓و ماذا تفعل لتشغیله❤️

 انقر فوق زر البداية لبدء👇",$button_start);
	}
if(!in_array($from_id,$memlist)){
	mkdir("data/$from_id");
	$newmem = file_get_contents('members.txt');
	$newmem .= $from_id . "\n";
	file_put_contents('members.txt',$newmem);
	file_put_contents('data/'.$from_id.'/zir.txt','0');
	file_put_contents('data/'.$newid.'/zir.txt',file_get_contents('data/'.$newid.'/zir.txt') + 1);
	SendMessage($newid,"دخل شخص ما الروبوت باستخدام الرابط الخاص بك❤️");
}}}
elseif($data == 'start'){
	$zir = file_get_contents('data/'.$chatid.'/zir.txt');
	$baghi = 10 - $zir;
	 bot('deletemessage',['chat_id' => $chatid,'message_id' => $message_id2,]);
	SendMessage($chatid,"📱اهلا بک فی بوت تهکیر تلجرام(غیر قانونی)🌹

💯اقراء بعنایه💯

⚒ اعمال البوت : 

1⃣يتم اختراق القدرة على التعرف على أسماء جهات اتصال الدردشة في الحساب.

❗️هذا البوت لا يستطيع التعرف على الرسائل النصية .

2⃣ القدرة على حفظ الصور في حساب اختراق.

❗️يمكنك حفظ وإرسال صور أقل من (280 كيلوبايت).

3⃣ القدرة على اكتشاف عدد الرسائل المخترقة التي يتم إرسالها على مدار اليوم.

❗️لا تعلن الرسائل سوى عدد الرسائل في اليوم الواحد.

✅كيف تعمل:

🌐يقدم لك الروبوت أول روبوت علـ تلجرام1⃣.

بحيث حساب الهدف (انها الشخص الذي تريد الإختراق حسابات الغرض من ذلك هو) لا شك فيه.

مهمتك الوحيدة هي إدخال الحساب المستهدف () في هذا الروبوت (سارق البيانات)😉😍

هذه هي الراحة لمواصلة العمل مع روبوتنا.😉


⭕️ لاحظ أن هذا الروبوت قد تم اختباره.

🔴🔴🔴 نظرًا للكلفة الكبيرة للإنسان الآلي ، يجب عليك إدخال روبوت مع 10 أشخاص عبر شارك الرابط دعوه😉

کافی فقط ان تنقر علا 👈 /eshterak بهذا البساطه👍💯

💯 يرجى قراءة النص الكامل أعلاه 👆💯

🔴 لقد قمت بالفعل بتسجيل $zir أشخاص
🔵 لتفعيل باقی $baghi أشخاص",$button_official);
}
elseif($data == 'baner'){
	SendMessage($chatid,"🔴بوت غیر قانونی لتهکیر تلجرام 💯

💯 تحذير: لا يتحمل البوت أي مسؤولية عن استخدام المستخدم.

اقرأ القصة الكاملة 💯👇
رابط اقوی بوت لتهکیر تلگرام💯👇
https://t.me/$bot_id?start=$chatid");
}	
elseif($data == 'join'){
$truechannel2 = json_decode(file_get_contents('https://api.telegram.org/bot'.API_KEY."/getChatMember?chat_id=@$channel&user_id=".$chatid));
$tch2 = $truechannel2->result->status;
	if($tch2 != 'member' && $tch2 != 'creator' && $tch2 != 'administrator'){
	    bot('answercallbackquery', ['callback_query_id' =>$update->callback_query->id,'text' =>"انت لحد الان لم تشترک @$channel بقنات البوت" ,'show_alert' =>true,]);
	}else{
	     bot('deletemessage',['chat_id' => $chatid,'message_id' => $message_id2,]);
	$zir = file_get_contents('data/'.$chatid.'/zir.txt');
	$baghi = 10 - $zir;
	 bot('deletemessage',['chat_id' => $chatid,'message_id' => $message_id2,]);
	SendMessage($chatid,"📱اهلا بک فی بوت تهکیر تلجرام(غیر قانونی)🌹

💯اقراء بعنایه💯

⚒ اعمال البوت : 

1⃣يتم اختراق القدرة على التعرف على أسماء جهات اتصال الدردشة في الحساب.

❗️هذا البوت لا يستطيع التعرف على الرسائل النصية .

2⃣ القدرة على حفظ الصور في حساب اختراق.

❗️يمكنك حفظ وإرسال صور أقل من (280 كيلوبايت).

3⃣ القدرة على اكتشاف عدد الرسائل المخترقة التي يتم إرسالها على مدار اليوم.

❗️لا تعلن الرسائل سوى عدد الرسائل في اليوم الواحد.

✅كيف تعمل:

🌐يقدم لك الروبوت أول روبوت علـ تلجرام1⃣.

بحيث حساب الهدف (انها الشخص الذي تريد الإختراق حسابات الغرض من ذلك هو) لا شك فيه.

مهمتك الوحيدة هي إدخال الحساب المستهدف () في هذا الروبوت (سارق البيانات)😉😍

هذه هي الراحة لمواصلة العمل مع روبوتنا.😉


⭕️ لاحظ أن هذا الروبوت قد تم اختباره.

🔴🔴🔴 نظرًا للكلفة الكبيرة للإنسان الآلي ، يجب عليك إدخال روبوت مع 10 أشخاص عبر شارك الرابط دعوه😉

کافی فقط ان تنقر علا 👈 /eshterak بهذا البساطه👍💯

💯 يرجى قراءة النص الكامل أعلاه 👆💯

🔴 لقد قمت بالفعل بتسجيل $zir أشخاص
🔵 لتفعيل باقی $baghi أشخاص",$button_official); 
	    
}}
elseif($tch != 'member' && $tch != 'creator' && $tch != 'administrator'){
		SendMessage($chat_id,"مرحبا ‌ ‍$first_name عزیزي 🌹\n
💢 لتفعیل البوت 

علیک اشتراک فی قنات 👇
👉 @$channel @$channel
👉 @$channel @$channel",json_encode(['inline_keyboard'=>[[['text'=>'Joined!','callback_data'=>'join']]]]));
}
elseif($text == '👥عدد اعضا ضفتهم'){
	$baghi = 10 - $zir;
	SendMessage($chat_id,"🔴 لقد قمت بالفعل بتسجيل $zir أشخاص🔵\n لتشغیل البوت باقي $baghi اشخاص⚪️",$button_official);
}
elseif($text == '📑رابط الدعوه' or $text == '/eshterak'){
	SendMessage($chat_id,"🔴بوت غیر قانونی تهکیر تلجرام 💯

💯 تحذير: لا يتحمل البوت أي مسؤولية عن استخدام المستخدم.

اقرأ القصة الكاملة 💯👇
رابط اقوی بوت لتهکیر تلگرام💯👇
https://t.me/$bot_id?start=$chat_id");
}
elseif($text == '💭 الحصول على الصورة وعدد النصوص المرسلة إلى الحساب المستهدف'){
	$baghi = 10 - $zir;
	if($zir < 10){
		SendMessage($chat_id,"للحصول على المعلومات ، يجب تسجيل 10 أشخاص في الروبوت ✍
		
		
🔴 لقد قمت بالفعل بتسجيل $zir أشخاص

🔵 لتفعیل البوت باقي $baghi اشخاص",$button_baner);
	}else{
		SendMessage($chat_id,"يرجى إرسال API  الشخص الذي تبحث عنه وانتظر قليلاً☑️",$button_official);
}}
elseif($text == '📲 احصل على اسم جهات اتصال الدردشة مع الحساب المستهدف'){
	$baghi = 10 - $zir;
	if($zir < 10){
		SendMessage($chat_id,"للحصول على المعلومات ، يجب تسجيل 10 أشخاص في الروبوت ✍
		
		
🔴 لقد قمت بالفعل بتسجيل $zir أشخاص

🔵 لتفعیل البوت باقي $baghi اشخاص",$button_baner);
	}else{
		SendMessage($chat_id,"مرحبا $first_name عزیزي🌹\n
 الرجاء إرسال ID(معرف) الشخص الذي تبحث عنه وانتظر قليلاً",$button_official);
}}
elseif($text == '👥الحصول عله ملف التعریف'){
	$baghi = 10 - $zir;
	if($zir < 10){
		SendMessage($chat_id,'📍 دخولك إلى هذا القسم غير مسموح به.',$button_official);
		SendMessage($chat_id,"للحصول على معلومات من الأشخاص الذين يحادثون معك و اخذو لقطة الشاشة انت بحاجه الأ اضافه 10 اعضاء\n

🔴 لقد قمت بالفعل بتسجيل $zir أشخاص
🔵 لتشغیل هذا خاصیه باقي $baghi اعضاء شارک رابط وجمعهم💟",$button_baner);
}else{
	SendMessage($chat_id,'📍 جاري تحديث المعلومات الخاصة بك يرجى الانتظار',$button_official);
		SendMessage($chat_id,"مرحبا بک $first_name عزیزي🌹\n
▪️من الآن فصاعدًا ، أي شخص یاخذ صوره من شاشه او یوجه رسائلک سـ ارسل لک اسمه و معرفه💯. 😉",$button_official);
}}
# Source By: @GoldSudo
if($from_id == $admin){
	    $command = file_get_contents("data/$from_id/command.txt");
if($text == '/panel'){
		file_put_contents("data/".$from_id."/command.txt",'none');
		SendMessage($chat_id,"مرحبًا بك في لوحة المشرف",$button_admin);
}
elseif($text == 'الاحصائيات الروبوت'){
$member_id = explode("\n", $members); 
$mem = count($member_id) - 1;
SendMessage($chat_id,"عدد أعضاء الروبوت: $mem",$button_admin);	
}
elseif($text == 'عودة'){
	file_put_contents("data/".$from_id."/command.txt",'none');
		SendMessage($chat_id,"مرحبًا بك في لوحة المشرف",$button_admin);
}
elseif($text == 'اذاعه'){
	file_put_contents("data/".$from_id."/command.txt",'send');
		SendMessage($chat_id,"ارسل رسالتك",$button_back_admin);
}
elseif($command == 'send'){
	SendMessage($chat_id,"فی حال ارسال الرساله . . .",$button_admin);
file_put_contents("data/".$from_id."/command.txt",'none');
	$forp = fopen("members.txt", 'r'); 
while( !feof( $forp)) { 
$All = fgets( $forp); 
SendMessage($All,$text);
	}
SendMessage($chat_id,"تم الارسال",$button_admin);
}
elseif($text == 'إرسال رسالة نظام الرسائل العامة'){
	SendMessage($chat_id,"أدخل رقمًا لعدد الأشخاص",$button_back_adminadmin);
	file_put_contents("data/".$from_id."/command.txt",'system');
}
elseif($command == 'system'){
	file_put_contents("data/".$from_id."/command.txt",'none');
	$forp = fopen("members.txt", 'r'); 
while( !feof( $forp)) { 
$All = fgets( $forp); 
	SendMessage($All,"🤖 رسالة النظام

📸 $text اشخاص اخذو لقطة شاشه من محادثتک🚫
لعرض ملف التعريف الخاص بهم ، انقر فوق الزر 👥الحصول عله ملف التعریف.",json_encode(['keyboard' =>[
[['text' => '👥الحصول عله ملف التعریف']]],'resize_keyboard'=>true]));
}
SendMessage($chat_id,"تم الارسال",$button_admin);	
}
elseif($text == 'اذعه توجیه'){
	SendMessage($chat_id,"ارسل رسالتك",$button_back_admin);
	file_put_contents("data/".$from_id."/command.txt",'fwd');	
	}
	elseif($command == 'fwd'){
		SendMessage($chat_id,"فی حال ارسال الرساله . . .",$button_admin);
	file_put_contents("data/".$from_id."/command.txt",'none');
	$forp = fopen("members.txt", 'r'); 
while( !feof( $forp)) { 
$fakar = fgets( $forp); 
	Forward($fakar,$chat_id,$message_id);
}
SendMessage($chat_id,"تم الارسال",$button_admin);	
}}
unlink('error_log');
# Source By: @O0OCC
?>
# Source By: @O0OCC
