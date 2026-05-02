<?php
$xml_path = '../club.xml';

// 1. التأكد من استقبال طلب الحذف
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $xml_path = "../club.xml"; // المسار الصحيح للملف خارج مجلد web

    if (file_exists($xml_path)) {
        // تحميل الملف
        $xml = simplexml_load_file($xml_path);
        
        // 2. استخدام XPath للوصول المباشر للعضو مهما كان مكانه في الملف
        // يبحث عن أي وسم 'membre' يمتلك خاصية id تساوي المعرف المطلوب
        $targets = $xml->xpath("//membre[@id='$id_to_delete']");
        
        if (!empty($targets)) {
            // 3. حذف العضو الذي تم العثور عليه
            $dom = dom_import_simplexml($targets[0]);
            $dom->parentNode->removeChild($dom);
            
            // 4. حفظ التغييرات في ملف XML وتنسيقه بشكل جميل
            $xml_save = dom_import_simplexml($xml)->ownerDocument;
            $xml_save->formatOutput = true;
            $xml_save->save($xml_path);
            
            // 5. العودة للصفحة لتحديث الجدول واختفاء الاسم
            header("Location: index.php?status=deleted");
            exit;
        }
    }
}

// معالجة تسجيل نتيجة مسابقة جديدة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrire_concours'])) {
    $xml_path = "../club.xml"; // المسار الصحيح للملف
    
    if (file_exists($xml_path)) {
        // تحميل الملف مع تفعيل معالجة الأخطاء
        $xml = simplexml_load_file($xml_path);
        
        // الخطوة الأهم: إذا لم يجد الكود قسم results فإنه ينشئه فوراً
        if (!isset($xml->results)) {
            $xml->addChild('results');
        }
        
        // إضافة النتيجة داخل قسم results
        $nouvelleResultat = $xml->results->addChild('resultat');
        $nouvelleResultat->addChild('id_membre', $_POST['id_membre']);
        $nouvelleResultat->addChild('id_concours', $_POST['id_concours']);
        $nouvelleResultat->addChild('score', $_POST['score']);
        
        // حفظ الملف بالتنسيق الصحيح
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save($xml_path);
        
        $message_concours = "تم تسجيل النتيجة بنجاح في ملف XML!";
    }
}
// معالجة البيانات عند الضغط على زر "تسجيل"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    if (file_exists($xml_path)) {
        $xml = simplexml_load_file($xml_path);
        
        // إضافة عضو جديد في قسم membres
        $nouveauMembre = $xml->membres->addChild('membre');
        $nouveauMembre->addAttribute('id', $_POST['id']);
        $nouveauMembre->addChild('nom', $_POST['nom']);
        $nouveauMembre->addChild('prenom', $_POST['prenom']);
        $nouveauMembre->addChild('email', $_POST['email']);
        
        // حفظ التعديلات بتنسيق جميل
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save($xml_path);
        
        $message = "تمت إضافة العضو بنجاح وحفظه في ملف XML!";
        // معالجة حذف عضو

        
        // حفظ التعديلات في الملف
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save($xml_path);
        
        // إعادة توجيه للصفحة لتحديث الجدول
        header("Location: index.php");
        exit;
    }
}
    

// قراءة البيانات للعرض
$xml = simplexml_load_file($xml_path);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech - Gestion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🏆 إدارة أعضاء نادي Info_Tech</h1>

    <?php if(isset($message)) echo "<p class='success'>$message</p>"; ?>

    <!-- نموذج الإضافة كما في مثال الأستاذة -->
    <div class="form-section">
        <h3>➕ إضافة عضو جديد (Nouvelle Inscription)</h3>
        <form method="POST">
            <input type="text" name="id" placeholder="المعرف (مثال: M009)" required>
            <input type="text" name="nom" placeholder="اللقب" required>
            <input type="text" name="prenom" placeholder="الاسم" required>
            <input type="email" name="email" placeholder="البريد الإلكتروني" required>
            <button type="submit" name="ajouter">إضافة العضو</button>
        </form>
    </div>
<div class="form-section" style="background: #e8f5e9; border-color: #a5d6a7;">
    <h3>📊 تسجيل عضو في مسابقة (Inscription au Concours)</h3>
    <form method="POST">
        <!-- قائمة اختيار الأعضاء من ملف XML -->
        <select name="id_membre" required style="padding: 10px; border-radius: 8px;">
            <option value="">اختر العضو</option>
            <?php foreach($xml->membres->membre as $m): ?>
                <option value="<?php echo $m['id']; ?>"><?php echo $m->prenom . " " . $m->nom; ?></option>
            <?php endforeach; ?>
        </select>

        <!-- قائمة اختيار المسابقات من ملف XML -->
       <select name="id_concours" required style="padding: 10px; border-radius: 8px;">
    <option value="">اختر المسابقة</option>
    <?php 
    // التأكد من المسار الصحيح للملف
    $xml_data = simplexml_load_file("../club.xml"); 

    if (isset($xml_data->concours)) {
        // نستخدم children() لأن لديك وسم <concours> داخل وسم <concours>
        foreach($xml_data->concours->concours as $item) {
            $c_id = (string)$item['id'];
            $c_name = (string)$item->titre; // هنا نستخدم titre كما هو موجود في ملفك

            echo "<option value='$c_id'>$c_name</option>";
        }
    }
    ?>
</select>


        <input type="number" name="score" placeholder="النتيجة (Score)" required style="width: 100px;">
        
        <button type="submit" name="inscrire_concours" style="background: #2e7d32;">تسجيل النتيجة</button>
    </form>
    <?php if(isset($message_concours)) echo "<p style='color: green;'>$message_concours</p>"; ?>
</div>
    <!-- جدول عرض الأعضاء -->
    <!-- جدول عرض الأعضاء المحدث -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>الاسم</th>
            <th>اللقب</th>
            <th>البريد الإلكتروني</th>
            <th>الإجراءات</th> <!-- عمود جديد -->
        </tr>
    </thead>
    <tbody>
        <?php foreach($xml->membres->membre as $m): ?>
        <tr>
            <td><?php echo $m['id']; ?></td>
            <td><?php echo $m->prenom; ?></td>
            <td><?php echo $m->nom; ?></td>
            <td><?php echo $m->email; ?></td>
            <td>
                <!-- رابط الحذف الذي يرسل الـ ID عبر الرابط -->
                <a href="index.php?delete_id=<?php echo $m['id']; ?>" 
                   onclick="return confirm('هل أنت متأكد من حذف هذا العضو؟')" 
                   style="color: red; text-decoration: none; font-weight: bold;">
                   ❌ حذف
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<div class="container" style="margin-top: 50px;">
    <h2 style="color: #d32f2f; border-bottom: 2px solid #d32f2f; padding-bottom: 10px;">🏆 لوحة المتصدرين (Leaderboard)</h2>
    <table>
        <thead>
            <tr>
                <th>المشارك</th>
                <th>المسابقة</th>
                <th>النتيجة (Score)</th>
            </tr>
        </thead>
        <tbody>
    <?php 
    if (isset($xml->results->resultat)) {
        foreach($xml->results->resultat as $res) {
            // 1. جلب اسم العضو
            $member_name = "غير معروف";
            foreach($xml->membres->membre as $m) {
                if((string)$m['id'] == (string)$res->id_membre) {
                    $member_name = $m->prenom . " " . $m->nom;
                    break;
                }
            }

            // 2. جلب اسم المسابقة (تعديل titre ليتوافق مع ملفك)
            $concours_name = "غير معروفة";
            if (isset($xml->concours)) {
                // نستخدم البحث العميق للعثور على المسابقة الصحيحة
                foreach($xml->concours->concours as $c) {
                    if((string)$c['id'] == (string)$res->id_concours) {
                        $concours_name = (string)$c->titre; // هنا استخدمنا titre بدلاً من nom_concours
                        break;
                    }
                }
            }

            echo "<tr>
                    <td>$member_name</td>
                    <td>$concours_name</td>
                    <td><strong>{$res->score}</strong></td>
                  </tr>";
        }
    }
    ?>
</tbody>
    </table>
</div>
</body>
</html>