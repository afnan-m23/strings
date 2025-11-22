//طول النص
$str = "Hello World";
$length = strlen($str);
echo "<pre>";

//تحويل الحروف
$upper = strtoupper($str); // تحويل إلى أحرف كبيرة
$lower = strtolower($str); // تحويل إلى أحرف صغيرة
$ucfirst = ucfirst($str); // أول حرف كبير
$ucwords = ucwords($str); // كل كلمة تبدأ بحرف كبير
echo "<pre>";

//البحث والاستبدال
$pos = strpos($str, "World"); // موقع أول ظهور
$replace = str_replace("World", "PHP", $str); // استبدال نص
echo "<pre>";

//تقطيع النص
$substr = substr($str, 0, 5); 
echo "<pre>";

//التحقق والتصفيه
$isEmpty = empty($str); // التحقق إذا كان فارغ
$trimmed = trim("  Hello  "); // إزالة المسافات من البداية والنهاية
echo "<pre>";

//دمج وفصل النصوص
$exploded = explode(" ", $str); // تحويل النص إلى مصفوفة
$imploded = implode("-", ["Hello", "PHP"]); // تحويل المصفوفة إلى نص
echo "<pre>";

//تشفير وفك النصوص
$md5 = md5($str); // تشفير MD5
$sha1 = sha1($str); // تشفير SHA1

