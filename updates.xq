(: 1. Insertion : إضافة عضو جديد كامل :)
(: سنقوم بإضافة عضو في فئة الذكاء الاصطناعي C2 :)
insert node 
  <membre id="M009" categorieRef="C2">
    <nom>Zerrouk</nom>
    <prenom>Lyna</prenom>
    <email>l.zerrouk@club.dz</email>
  </membre>
into doc("club.xml")//membres,

(: --- :)

(: 2. Modification : تعديل معامل مسابقة موجودة :)
(: سنقوم بتغيير معامل المسابقة CO2 من 2.0 إلى 2.5 :)
replace value of node doc("club.xml")//concours[@id="CO2"]/@coefficient
with "2.5",

(: --- :)

(: 3. Suppression : حذف مشارك محدد من مسابقة :)
(: سنقوم بحذف المشارك M003 من المسابقة CO2 :)
delete node doc("club.xml")//concours[@id="CO2"]//participant[@membreRef="M003"]