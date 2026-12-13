<?php

/**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 */
if (strpos("$_SERVER[REQUEST_URI]", "_tr.php") !== false) {
    header("location: index.php");
}

# INFORMATION DESK
$lang["Connection is successful."] = "Veritabanı bağlantısı başarılı.";
$lang["Cannot connect to database."] = "Veritabanına ulaşılamıyor.";
$lang["Operation failed while trying to login."] = "Giriş yapılmaya çalışırken işlem iptal edildi.";
$lang["The information is missing."] = "Bazı bilgiler eksik.";
$lang["Passwords do not match."] = "Şifreler eşleşmiyor.";
$lang["A user with the exact name provided already exists."] = "Bu isme sahip bir kullanıcı zaten mevcut.";
$lang["A site with the exact name provided already exists."] = "Bu isme sahip bir site zaten mevcut.";
$lang["The user does not exists."] = "Kullanıcı mevcut değil.";
$lang["Please enter a username."] = "Lütfen bir kullanıcı adı girin.";
$lang["Please enter a name."] = "Lütfen bir ad girin.";
$lang["Please enter a surname."] = "Lütfen bir soyad girin.";
$lang["Please enter an email."] = "Lütfen bir eposta girin.";
$lang["Please enter a password."] = "Lütfen bir şifre girin.";
$lang["Please enter password again."] = "Lütfen şifrenizi tekrar girin.";
$lang["Please enter a site name."] = "Lütfen bir site adı girin.";
$lang["Please enter a date."] = "Lütfen bir tarih girin.";
$lang["Please choose a rank."] = "Lütfen bir rütbe seçin.";
$lang["Please fill out the field."] = "Lütfen zorunlu alanı doldurun.";
$lang["Wrong password."] = "Yanlış şifre.";
$lang["Your message was sent, we will be back to you on that shortly."] = "Mesajınız iletildi, kısa sürede size dönüş yapacağız.";
$lang["Change has failed."] = "Değişiklik başarısız oldu.";
$lang["Change has been made."] = "Değişiklik yapıldı.";
$lang["Please refresh the page."] = "Lütfen sayfayı yenileyin.";
$lang["Page created."] = "Sayfa oluşturuldu.";
$lang["Page deleted."] = "Sayfa silindi.";
$lang["Page sort updated."] = "Sayfa sırası güncellendi.";
$lang["Category created."] = "Kategori oluşturuldu.";
$lang["Category deleted."] = "Kategori silindi.";
$lang["Now go to the edit page."] = "Şimdi düzenleme sayfasına gidin.";
$lang["Please fill in the fields."] = "Lütfen boş bıraktığınız alanları doldurun.";
$lang["Don't you have an account yet?"] = "Henüz bir hesabın yok mu?";
$lang["Your message has been sent."] = "Mesajınız gönderildi.";
$lang["Your message could not been sent. Mailer Error: "] = "Mesajınız gönderilemedi. Mail Hatası: ";
$lang["Your message could not been sent."] = "Mesajınız gönderilemedi.";

# MEDIA ISSUES
$lang["File is not an image nor a video."] = "Dosya bir fotoğraf veya video değil.";
$lang["Sorry, your file is too large."] = "Üzgünüz, dosyanızın boyutu çok büyük.";
$lang["Sorry, only JPG, JPEG, PNG, GIF, MP4 & M4V files are allowed."] = "Üzgünüz, yalnızca JPG, JPEG, PNG, GIF, MP4 & M4V dosyaları desteklenmektedir.";
$lang["There was an error uploading your file."] = "Dosyanızı yüklerken bir hata oluştu.";
$lang["File has been deleted."] = "Dosya silindi.";
$lang["There was an error deleting your file."] = "Dosya silinirken bir hata oluştu.";
$lang["Delete File"] = "Dosyayı Sil";
$lang["Are you sure you want to delete this file?"] = "Bu dosyayı silmek istediğinize emin misiniz?";

# GENERAL
$lang["Hello"] = "Merhaba";
$lang["All"] = "Hepsi";
$lang["Menu"] = "Menü";
$lang["Layouts"] = "Düzen";
$lang["Error"] = "Hata";
$lang["View"] = "Görüntüle";
$lang["Advanced"] = "İleri Düzey";
$lang["Develop"] = "Geliştir";
$lang["Button"] = "Buton";
$lang["Link"] = "Bağlantı";
$lang["to"] = "ila";
$lang["Copyright"] = "Telif Hakkı";
$lang["All rights reserved."] = "Tüm hakları saklıdır.";
$lang["Information"] = "Bilgiler";
$lang["Warning!"] = "Uyarı!";
$lang["See All"] = "Hepsini Gör";
$lang["Copy"] = "Kopyala";
$lang["Sort by"] = "Sıralama";
$lang["Load More"] = "Daha Fazla Yükle";

# zSETUP
$lang["or"] = "veya";
$lang["Setup."] = "Kurulum.";
$lang["Choose a language to start."] = "Başlamak için bir dil seçin.";
$lang["Input your data to create your own control panel."] = "Kendi kontrol panelini oluşturmak için bilgilerini girin.";
$lang["Input your data to log in your own control panel."] = "Kendi kontrol paneline giriş yapmak için bilgilerini girin.";
$lang["Thanks for choosing"] = "Bizi seçtiğiniz için teşekkürler";
$lang["ultimate Z."] = "ultimate Z.";
$lang["Test your database connection."] = "Veritabanı bağlantınızı test edin.";
$lang["I have a database"] = "Bir veritabanım var";
$lang["I do not have a database"] = "Bir veritabanım yok";
$lang["Go Back"] = "Geri Dön";
$lang["Continue"] = "Devam Et";
$lang["Database created."] = "Veritabanı oluşturuldu.";
$lang["Database could not created."] = "Veritabanı oluşturulamadı.";
$lang["Create tables."] = "Tabloları oluştur.";
$lang["Tables created."] = "Tablolar oluşturuldu.";
$lang["Tables could not created."] = "Tablolar oluşturulamadı.";
$lang["Enter a database name."] = "Bir veritabanı adı girin.";
$lang["Database already exists."] = "Veritabanı zaten mevcut.";
$lang["Connection cannot be established with this user."] = "Bu kullanıcıyla bağlantı kurulamadı.";
$lang["Site created."] = "Site oluşturuldu.";

# zFORM
$lang["Username"] = "Kullanıcı Adı";
$lang["Name"] = "Ad";
$lang["Surname"] = "Soyadı";
$lang["Email"] = "Eposta";
$lang["Password"] = "Şifre";
$lang["Confirm Password"] = "Tekrar Şifre";
$lang["Old Password"] = "Eski Şifre";
$lang["New Password"] = "Yeni Şifre";
$lang["Rank"] = "Rütbe";
$lang["Create"] = "Oluştur";
$lang["Keep me logged in"] = "Beni Hatırla";
$lang["Log in"] = "Giriş Yap";
$lang["Log out"] = "Çıkış Yap";
$lang["Sign Up"] = "Üye Ol";
$lang["Site name"] = "Site adı";
$lang["Save"] = "Kaydet";
$lang["Send"] = "Gönder";
$lang["Reset"] = "Sıfırla";
$lang["Check"] = "Kontrol Et";
$lang["Accept"] = "Evet";
$lang["Close"] = "Kapat";
$lang["Submit"] = "Tamamla";
$lang["Category..."] = "Kategori...";
$lang["Choose..."] = "Seç...";
$lang["Search..."] = "Ara...";
$lang["Type your message"] = "Mesajınızı girin";
$lang["Forgot your password?"] = "Şifreni mi Unuttun?";
$lang["Remember your account?"] = "Hesabını Hatırlıyor musun?";
$lang["Host"] = "Host";
$lang["Database"] = "Veritabanı";
$lang["New Database"] = "Yeni Veritabanı";
$lang["Category"] = "Kategori";
$lang["Update"] = "Güncelle";
$lang["Number"] = "Sayı";
$lang["Option"] = "Seçenek";
$lang["Date"] = "Tarih";
$lang["Dates"] = "Tarihler";
$lang["Daterange"] = "Tarih Aralığı";
$lang["Value"] = "Değer";
$lang["Options"] = "Seçenekler";
$lang["Multiple"] = "Birden fazla değerli";
$lang["Currency"] = "Para Birimi";
$lang["National ID"] = "TC Kimlik No";
$lang["Phone"] = "Telefon";
$lang["Cancel"] = "İptal";
$lang["Ok"] = "Tamam";
$lang["Clean dates"] = "Tarihleri temizle";
$lang["Select all"] = "Tümünü seç";
$lang["Deselect all"] = "Tüm seçimi kaldır";

# zLOGIN
$lang["Log in with your data that you entered during installation."] = "Kurulum sırasında girdiğiniz bildileri kullanarak giriş yapın.";

# zFORGOT
$lang["Forgot Password"] = "Şifremi Unuttum";
$lang["Input your email and we will send you reset password link."] = "Şifre sıfırlama bağlantısı için epostanızı girin.";
$lang["Enter a new password for your account."] = "Hesabınız için yeni bir şifre girin.";
$lang["A renew link has been sent to your e-mail."] = "E-posta hesabınıza bir yenileme bağlantısı gönderildi.";
$lang["Message could not be sent. Mailer Error: "] = "Mesaj gönderilemedi. Posta hatası: ";
$lang["You are using unauthorised ultimate Z account. Please contact your provider."] = "İzin verilmemiş bir ultimate Z hesabı kullanıyorsunuz. Lütfen sağlayıcınıza danışın.";
$lang["No account found for this e-mail."] = "Bu e-postaya bağlı bir hesap bulunamadı.";
$lang["Password updated."] = "Şifre güncellendi.";
$lang["Password Renew Link"] = "Şifre Yenileme Bağlantısı";
$lang["You requested to change your password, if this is not your doing, you can dismiss this e-mail."] = "Şifrenizi değiştirmek istediğinizi belirttiniz, eğer bunu siz yapmadıysanız bu e-postayı görmezden gelebilirsiniz.";
$lang["Click here"] = "Buraya tıklayarak";
$lang["to change your password"] = "şifrenizi değiştirin";

# zDASHBOARD
$lang["Welcome to the ultimate Z!"] = "ultimate Z'ye hoş geldiniz!";
$lang["Total Page Views"] = "Toplam Sayfa Görüntülenme";
$lang["Total Users"] = "Toplam Kullanıcı";
$lang["Total Pages"] = "Toplam Sayfa";
$lang["Visits"] = "Ziyaret";
$lang["Views by Pages"] = "Sayfalara Göre Ziyaretler";
$lang["Total Views by Period"] = "Zamana Göre Toplam Görüntülenme";

# zSETTINGS
$lang["Change Rank"] = "Rütbeyi Değiştir";
$lang["Change Username"] = "Kullanıcı Adını Değiştir";
$lang["Change Name"] = "Adı Değiştir";
$lang["Change Password"] = "Şifre Değiştir";
$lang["Change Language"] = "Dili Değiştir";
$lang["Change Email"] = "Epostayı Değiştir";
$lang["Change Avatar"] = "Profili Değiştir";
$lang["Select Language"] = "Bir Dil Seç";
$lang["Site Settings"] = "Site Ayarları";
$lang["Site Name"] = "Site Adı";
$lang["Enable site"] = "Siteyi etkinleştir";
$lang["Disable site"] = "Siteyi devre dışı bırak";
$lang["This option will determine whether your website should be open to the internet or not. If this is disabled, the system will recognise your IP and let you see the website, but others will not."] = "Bu seçenek sitenizin internette erişime açık olup olmamasını belirler. Eğer devre dışı bırakırsanız, sistem sizin IP adresinizi saptayacak ve size sitenizi gösterecektir, fakat internette siteniz kapalı olacaktır.";
$lang["404 Error Page"] = "404 Hata Sayfası";
$lang["Enable 404 error page"] = "404 hata sayfasını etkinleştir";
$lang["Disable 404 error page"] = "404 hata sayfasını devre dışı bırak";
$lang["This option will determine whether your website should display a 404 error page, or redirect to homepage when an unknown url entered."] = "Bu seçenek var olmayan bir url girildiğinde bir 404 hata sayfasının mı görüntüleneceğini yoksa anasayfaya mı yönlendirileceğini belirler.";
$lang["Enable or Disable Languages on Frontend"] = "Frontend'de Dilleri Etkinleştir veya Devre Dışı Bırak";
$lang["Software Update"] = "Yazılım Güncellemesi";
$lang["Please make sure you are accepting any possible errors when you update the software."] = "Lütfen güncelleme sonrası olası hataların çıkabileceğini kabul ederek güncelleyin.";
$lang["Updating"] = "Güncelleniyor";
$lang["Please wait, your ultimate Z is upping..."] = "Lütfen bekleyin, ultimate Z'niz yükseltiliyor...";
$lang["Are you sure you want to update ultimate Z?"] = "ultimate Z'yi güncellemek istediğinize emin misiniz?";
$lang["E-commerce Options"] = "E-ticaret Ayarları";
$lang["If this is to be an e-commerce network, enable the switch."] = "Eğer bu bir e-ticaret platformu olacaksa, bu seçeneği etkinleştirin.";
$lang["Enable e-commerce settings"] = "E-ticaret ayarlarını etkinleştir";
$lang["Disable e-commerce settings"] = "E-ticaret ayarlarını devre dışı bırak";
$lang["Select Login Type for ultimate Z"] = "ultimate Z için Bir Giriş Yöntemi Seçin";
$lang["Select a Type"] = "Bir Tip Seçin";
$lang["Name and Surname"] = "Ad ve Soyad";
$lang["Date Format"] = "Tarih Formatı";
$lang["European Format"] = "Avrupa Formatı";
$lang["American Format"] = "Amerika Formatı";
$lang["E-commerce Type"] = "E-ticaret Tipi";
$lang["Form Settings"] = "Form Ayarları";
$lang["Number Format"] = "Sayı Ayarları";
$lang["Thousands Separator"] = "Binlik Ayracı";
$lang["Decimals"] = "Küsurat Basamak Sayısı";
$lang["Decimal Point"] = "Küsurat Ayracı";
$lang["Pagination Type"] = "Sayfalandırma Tipi";
$lang["Infinite scroll"] = "Sonsuz kaydırma";
$lang["Pagination"] = "Sayfalandırma";
$lang["Caches have been cleared."] = "Ön bellek temizlendi.";
$lang["Clear Caches"] = "Ön Belleği Temizle";
$lang["This action will erase all caches from your website."] = "Bu işlem sitenizin ön belleğindeki tüm veriyi silecektir.";
$lang["Time & Number Options"] = "Zaman & Sayı Ayarları";

# zPAGE EDIT
$lang["View Page"] = "Sayfayı Görüntüle";
$lang["Page List"] = "Sayfa Listesi";
$lang["Sort by Category"] = "Kategoriye göre Filtrele";
$lang["Sort"] = "Sıra";
$lang["Template"] = "Şablon";
$lang["Choose a Template"] = "Bir Şablon Seç";
$lang["Edit"] = "Düzenle";
$lang["Editing page:"] = "Bu sayfayı düzenliyorsunuz:";
$lang["Add New Page"] = "Yeni Sayfa Ekle";
$lang["Title"] = "Başlık";
$lang["Text"] = "Metin";
$lang["URL with / at start"] = "Başında / ifadesi olan bir URL girin";
$lang["Holders"] = "Tutucular";
$lang["Add a New Holder"] = "Yeni Bir Tutucu Ekle";
$lang["Delete"] = "Sil";
$lang["Delete Page"] = "Sayfayı Sil";
$lang["Seperate each category with comma"] = "Her bir kategoriyi virgül ile ayırın";
$lang["Are you sure you want to delete this page?"] = "Bu sayfayı silmek istediğinize emin misiniz?";
$lang["Delete Holder"] = "Tutucuyu Sil";
$lang["Are you sure you want to delete this holder?"] = "Bu tutucuyu silmek istediğinize emin misiniz?";
$lang["Meta Description"] = "Meta Açıklaması";
$lang["If you do not enter a meta description, the first text on the page will be used."] = "Eğer bir meta açıklaması girmezseniz, sayfadaki ilk bulunan metin geçerli olacaktır.";
$lang["Block"] = "Blok";
$lang["Subpage"] = "Alt Sayfa";
$lang["Not a subpage."] = "Bir alt sayfa değil.";
$lang["Uncheck this switch, if you want this page to be a subpage of another."] = "Eğer bu sayfanın, başka bir sayfanın alt sayfası olmasını istiyorsanız, bu tuşa basın.";
$lang["Status"] = "Durum";
$lang["Page status"] = "Sayfa durumu";
$lang["Determine whether the page should active or not."] = "Sayfanın aktif olarak görüntülenip görüntülenemeyeceğini belirleyin.";
$lang["Hide upload panel."] = "Yükleme ekranını gizle.";
$lang["Click to upload your media."] = "Medya yüklemek için tıklayın.";
$lang["Please enter a valid page url."] = "Lütfen geçerli bir sayfa url'si girin.";
$lang["A page with the same url already exists."] = "Bu url'ye sahip bir sayfa zaten mevcut.";
$lang["Variations"] = "Varyasyonlar";
$lang["Save and edit the page"] = "Kaydet ve sayfayı düzenle";
$lang["Save and add a new page"] = "Kaydet ve yeni sayfa ekle";

# zCATEGORY EDIT
$lang["Category List"] = "Kategori Listesi";
$lang["Add New Category"] = "Yeni Kategori Ekle";
$lang["Editing category:"] = "Bu kategoriyi düzenliyorsunuz:";
$lang["Delete Category"] = "Kategoriyi Sil";
$lang["Are you sure you want to delete this category?"] = "Bu kategoriyi silmek istediğinize emin misiniz?";

# zDATABASE
$lang["Table"] = "Tablo";
$lang["Number of Rows"] = "Satır Sayısı";

# zUSER
$lang["Add a User"] = "Yeni Bir Kullanıcı Ekle";
$lang["Delete User"] = "Kullanıcıyı Sil";
$lang["Are you sure you want to delete this user?"] = "Bu kullanıcıyı silmek istediğinize emin misiniz?";
$lang["My Addresses"] = "Adreslerim";
$lang["Add New Address"] = "Yeni Adres Ekle";
$lang["Edit Address"] = "Adresi Düzenle";
$lang["Address Name"] = "Adres Adı";
$lang["Address Line 1"] = "Adres Satırı 1";
$lang["Address Line 2"] = "Adres Satırı 2";
$lang["Country"] = "Ülke";
$lang["City"] = "Şehir";
$lang["Zip Code"] = "Posta Kodu";
$lang["Delete Address"] = "Adresi Sil";
$lang["Are you sure you want to delete this address?"] = "Bu adresi silmek istediğinize emin misiniz?";
$lang["Profile Settings"] = "Profil Ayarları";

# zFAVICON
$lang["Desktop Browsers"] = "Masaüstü Tarayıcıları";
$lang["Search Engines"] = "Arama Motorları";
$lang["Normal Theme"] = "Normal Tema";
$lang["Dark Theme"] = "Koyu Tema";
$lang["Use the original image."] = "Asıl resmi kullan.";
$lang["Add margins and background."] = "Boşluk ve arkaplan rengi ekle.";
$lang["Background"] = "Arkaplan Rengi";
$lang["Background Radius"] = "Arkaplan Pahı";
$lang["Image Size"] = "Resim Boyutu";
$lang["iOS Icon"] = "iOS İkonu";
$lang["iPhone and iPad users can pin your web site on their home screen. The link looks like a native app."] = "iPhone ve iPad kullanıcıları sitenizi ana ekranlarına sabitleyebilirler. Bu bağlantı herhangi bir uygulama gibi görünür.";
$lang["Android Chrome Icon"] = "Android Chrome İkonu";
$lang["Add to Homescreen is a also a feature of Android Chrome."] = "Ana ekrana ekleme özelliği aynı zamanda Android Chrome'un da bir özelliği.";
$lang["Apply a slight drop shadow."] = "Ufak bir gölge ekle.";
$lang["Windows 8 and 10 Icon"] = "Windows 8 ve 10 İkonu";
$lang["Windows 8 and 10 users can pin your web site on their start menu."] = "Windows 8 ve 10 kullanıcıları internet sitenizi başlat çubuğuna sabitleyebilirler.";
$lang["Preferably, choose one suggested for the Windows Metro UI."] = "Tercihen, Windows Metro arayüzü için önerilen bir renk seçin.";
$lang["Use white logo, for transparent background logos."] = "Arkaplanı transparan olan logolar için, beyaz logoya çevir.";
$lang["macOS Safari Icon"] = "macOS Safari İkonu";
$lang["Safari implements pinned tabs and takes advantage of the MacBook Touch Bar. This feature relies on an SVG icon."] = "Safari sabit sekmeler için uyarlama yapar ve MacBook'larda Touch Bar'ı kullanır. Bu özellik SVG ikonu ile çalışır.";
$lang["Pinned Tab, No Focus"] = "Sabit Sekme, Açılmamış";
$lang["Pinned Tab, With Focus"] = "Sabit Sekme, Açılmış";
$lang["Touch Bar"] = "Touch Bar";
$lang["Theme Color"] = "Tema Rengi";
$lang["Creating Files"] = "Dosyalar Oluşturuluyor";
$lang["Wait until your files created..."] = "Lütfen dosyalarınız oluşturulurken biraz bekleyin...";

# zHOLDERS
$lang["Holders List"] = "Tutucu Listesi";
$lang["Add New Holder"] = "Yeni Tutucu Ekle";
$lang["Edit Holder"] = "Tutucuyu Düzenle";
$lang["Partials"] = "Kısımlar";
$lang["Partial Type"] = "Kısım Tipi";
$lang["Partial Name"] = "Kısım Adı";
$lang["Input"] = "Kısa Metin";
$lang["Image"] = "Görsel";
$lang["Images"] = "Görseller";
$lang["Checklist"] = "Kontrol Listesi";
$lang["Feature"] = "Özellik";
$lang["Feature List"] = "Özellik Listesi";
$lang["Empty"] = "Boş";

# zMEDIA
$lang["Create New Folder"] = "Yeni Klasör Oluştur";
$lang["Size"] = "Boyut";
$lang["Modified"] = "Son değiştirilme";
$lang["Permissions"] = "İzinler";
$lang["upload files"] = "dosya yükle";
$lang["create folder"] = "yeni klasör";
$lang["copy"] = "kopyala";
$lang["cut"] = "kes";
$lang["paste"] = "yapıştır";
$lang["download"] = "indir";
$lang["rename"] = "yeniden adlandır";
$lang["delete"] = "sil";
$lang["This folder is empty."] = "Bu klasör boş.";
$lang["Hidden drive"] = "Gizli bellek";
$lang["File or directory not found."] = "Dosya veya klasör bulunamadı.";
$lang["Forbidden"] = "Yasaklandı";
$lang["XSRF Failure"] = "XSRF Hatası";
$lang["Not a directory."] = "Bir klasör değil.";
$lang["File with the same name already exists on this folder."] = "Aynı ada sahip bir dosya bu klasörde zaten mevcut.";
$lang["Files of this type are not allowed."] = "Bu uzantıya sahip dosyalara izin yoktur.";
$lang["Enter a New Name"] = "Yeni Bir Ad Girin";
$lang["Files successfully copied."] = "Dosyalar başarıyla kopyalandı.";
$lang["Files successfully cut."] = "Dosyalar başarıyla kesildi.";
$lang["Preview"] = "Önizleme";

# zBUILDS
$lang["Installed Builds"] = "Yüklü Geliştirmeler";
$lang["Install a Build"] = "Bir Geliştirme Yükleyin";
$lang["Installed Scripts"] = "Yüklü Paketler";
$lang["Please wait, do not close this window."] = "Lütfen bekleyin, bu pencereyi kapatmayın.";

# zCOMMERCE
if (isset($z) && isset($z->eCommerce_type)) {
    $lang["Product"] = $z->eCommerce_type == "product" ? "Ürün" : "Rezervasyon";
    $lang["Products"] = $z->eCommerce_type == "product" ? "Ürünler" : "Rezervasyonlar";
    $lang["product"] = $z->eCommerce_type == "product" ? "ürün" : "rezervasyon";
    $lang["products"] = $z->eCommerce_type == "product" ? "ürünler" : "rezervasyonlar";
    $lang["Order"] = $z->eCommerce_type == "product" ? "Sipariş" : "Rezervasyon";
    $lang["Orders"] = $z->eCommerce_type == "product" ? "Siparişler" : "Rezervasyonlar";
    $lang["order"] = $z->eCommerce_type == "product" ? "sipariş" : "rezervasyon";
    $lang["orders"] = $z->eCommerce_type == "product" ? "siparişler" : "rezervasyonlar";
    $lang["This is a product page"] = "Bu sayfa, bir " . $lang["product"] . " sayfasıdır";
    $lang["Determine whether the page is a product page or not."] = "Sayfanın bir " . $lang["product"] . " sayfası olup olmadığını belirleyin.";
    $lang["Product Features List"] = $lang["Product"] . " Özellikleri Listesi";
    $lang["Check this, if you want your product to be available when its status set to this."] = "Bunu işaretleyin, eğer bir " . $lang["product"] . " bu duruma getirildiğinde uygun olmasını istiyorsanız.";
    $lang["This product is available."] = "Bu " . $lang["product"] . " müsait.";
    $lang["This product is not available."] = "Bu " . $lang["product"] . " müsait değil.";
    $lang["Product Details"] = $lang["Product"] . " Detayları";
    $lang["My Orders"] = "Yaptığım " . ucfirst($lang["orders"]);
    $lang["Order Date"] = $lang["Order"] . " Tarihi";
    $lang["Order Summary"] = $lang["Order"] . " Özeti";
    $lang["Your order has been made."] = $lang["Product"] . " bilgileriniz alındı.";
    $lang["Go to your orders."] = ucfirst($lang["orders"]) . " sayfasına gidin.";
    $lang["Make order"] = $lang["Order"] . " Yap";
    $lang["Product List"] = $lang["Product"] . " Listesi";
    $lang["Delete Order"] = $lang["Order"] . ($z->eCommerce_type == "product" ? "i" : "u") . " Sil";
    $lang["Are you sure you want to delete this order?"] = "Bu " . $lang["order"] . ($z->eCommerce_type == "product" ? "i" : "u") . " silmek istediğinize emin misiniz?";
    $lang["Order deleted."] = $lang["Order"] . " silindi.";
    $lang["Maximum Products Per Page"] = "Sayfa Başına Maksimum " . $lang["Product"] . " Sayısı";
    $lang["Total Orders"] = "Toplam " . ucfirst($lang["orders"]);
    $lang["Total Orders by Day"] = "Güne Göre Toplam " . ucfirst($lang["orders"]);
    $lang["Latest Orders"] = "Son " . ucfirst($lang["orders"]);
    $lang["This is an all-products page"] = "Bu sayfa bir tüm-" . $lang["products"] . " sayfasıdır";
    $lang["Determine if the page has a list of products content, to get the necessary functions working from the serverside."] = "Bu sayfada " . $lang["products"] . " listesinin bulunduğu bir bölüm varsa işaretleyin, böylelikle sunucu tarafındaki fonksiyonlara erişim sağlanabilecek.";
}
$lang["Product*"] = "Ürün";
$lang["Reservation*"] = "Rezervasyon";
$lang["E-commerce"] = "E-ticaret";
$lang["Add New Feature"] = "Yeni Özellik Ekle";
$lang["Edit Feature"] = "Özelliği Düzenle";
$lang["Feature Type"] = "Özellik Tipi";
$lang["Delete Feature"] = "Özelliği Sil";
$lang["Are you sure you want to delete this feature?"] = "Bu özelliği silmek istediğinize emin misiniz?";
$lang["Feature created."] = "Özellik oluşturuldu.";
$lang["Feature deleted."] = "Özellik silindi.";
$lang["Feature sort updated."] = "Özellik sırası güncellendi.";
$lang["Currency Symbol"] = "Para Birimi Sembolü";
$lang["Status List"] = "Durum Listesi";
$lang["Add New Status"] = "Yeni Durum Ekle";
$lang["Edit Status"] = "Durumu Düzenle";
$lang["Delete Status"] = "Durumu Sil";
$lang["Are you sure you want to delete this status?"] = "Bu durumu silmek istediğinize emin misiniz?";
$lang["Status created."] = "Durum oluşturuldu.";
$lang["Status deleted."] = "Durum silindi.";
$lang["Payment Plan"] = "Ödeme Planı";
$lang["Price Left on Entrance"] = "Girişte Kalan Ödeme";
$lang["Night"] = "Gece";
$lang["Total Price"] = "Toplam Fiyat";
$lang["Proceed to Payment"] = "Ödemeye Geç";
$lang["Payment Date"] = "Ödeme Tarihi";
$lang["Visiting Dates"] = "Ziyaret Tarihleri";
$lang["Payment Details"] = "Ödeme Detayları";
$lang["Your Address"] = "Adresiniz";
$lang["Your E-mail"] = "E-mail Adresiniz";
$lang["Your National ID"] = "TC Kimlik Numaranız";
$lang["Payment Method"] = "Ödeme Yöntemi";
$lang["Successful"] = "Başarılı";
$lang["View Details"] = "Detayları Gör";
$lang["Filters"] = "Filtreler";
$lang["Showing results for:"] = "Şu aramanın sonuçları gösteriliyor:";
$lang["Customer"] = "Müşteri";
$lang["Customer Information"] = "Müşteri Bilgileri";
$lang["Price 1"] = "Toplam Fiyat";
$lang["Price 2"] = "Kalan Fiyat";
$lang["Card Number"] = "Kart Numarası";
$lang["Expiration"] = "Son Kullanma";
$lang["Security Code"] = "Güvenlik Kodu";
$lang["Make Your Payment"] = "Ödemeni Yap";
$lang["Edit Payment Method"] = "Ödeme Yöntemini Düzenle";
$lang["Send Payment Information"] = "Ödeme Bilgilerini Gönder";
$lang["Link copied."] = "Bağlantı kopyalandı.";
$lang["Mail has been sent."] = "Eposta gönderildi.";
$lang["Thank you for your interest in us. Here's your down-payment information. If this is not your doing, you can dismiss this e-mail."] = "Bizi tercih ettiğiniz için teşekkür ederiz. Ön ödeme bilgileriniz buradadır. Eğer bu durumdan haberiniz yoksa bu e-postayı görmezden gelebilirsiniz.";
$lang["to make your payment"] = "ödemenizi yapın";
$lang["Your Payment Information"] = "Ödeme Bilgileriniz";
$lang["Select a Bank"] = "Bir Banka Seçin";
$lang["Store Number"] = "Mağaza Numarası";
$lang["API User"] = "API Kullanıcısı";
$lang["API User Password"] = "API Kullanıcı Şifresi";
$lang["Payment Model"] = "Ödeme Modeli";
$lang["Store Key"] = "Store Key";
$lang["Bank Number"] = "Banka Numarası";

# SCRIPT: simple-datatables
$lang["entries per page"] = "gösterilen öge sayısı";
$lang["Showing [start] to [end] of [rows] entries"] = "Toplam [rows] ögeden [start] ila [end] arası gösteriliyor";
$lang["No entries found"] = "Sonuç bulunamadı";

# DATABASE / RUN QUERIES
$lang["You do not have permission."] = "Bu işlem için yetkiniz yok.";
$lang["Insert table…"] = "Tablo ekle…";
$lang["History"] = "Geçmiş";
$lang["Ctrl + Enter runs the query. Separate several statements with ;"] = "Ctrl + Enter sorguyu çalıştırır. Birden fazla sorguyu ; ile ayırın.";
$lang["Run"] = "Çalıştır";
$lang["Clear"] = "Temizle";
$lang["rows"] = "satır";
$lang["first rows shown"] = "satır gösteriliyor";
$lang["rows affected"] = "satır etkilendi";
$lang["last insert id"] = "son eklenen id";
$lang["Statement"] = "Sorgu";
$lang["This query changes or deletes data. Run it?"] = "Bu sorgu veriyi değiştirir veya siler. Çalıştırılsın mı?";
$lang["No rows."] = "Satır yok.";
$lang["Table not found."] = "Tablo bulunamadı.";
$lang["Tables of ultimate Z cannot be deleted."] = "ultimate Z tabloları silinemez.";
$lang["Table dropped."] = "Tablo silindi.";
$lang["tables"] = "tablo";
$lang["Engine"] = "Motor";
$lang["Collation"] = "Karşılaştırma";
$lang["View / Edit"] = "Görüntüle / Düzenle";
$lang["Query"] = "Sorgula";
$lang["This table and all of its rows will be deleted. Type the table name to confirm:"] = "Bu tablo ve tüm satırları silinecek. Onaylamak için tablo adını yazın:";
$lang["The table name does not match."] = "Tablo adı eşleşmiyor.";
$lang["Add Row"] = "Satır Ekle";
$lang["Edit Row"] = "Satırı Düzenle";
$lang["This table has no primary key: a row is matched by all of its values, and only the first match is changed."] = "Bu tablonun birincil anahtarı yok: satır tüm değerleriyle eşleştirilir ve yalnızca ilk eşleşme değiştirilir.";
$lang["Delete this row?"] = "Bu satır silinsin mi?";
$lang["empty = automatic"] = "boş = otomatik";
$lang["binary, not editable"] = "ikili veri, düzenlenemez";
$lang["Row added."] = "Satır eklendi.";
$lang["Row deleted."] = "Satır silindi.";
$lang["Code Editor"] = "Kod Editörü";
$lang["Templates"] = "Şablonlar";
$lang["File"] = "Dosya";
$lang["Code"] = "Kod";
$lang["Main Layout"] = "Ana İskelet";
$lang["Edit Code"] = "Kodu Düzenle";
$lang["file not found"] = "dosya bulunamadı";
$lang["Only the first rows are listed:"] = "Yalnızca ilk satırlar listeleniyor:";

# e-mail and updates (0.4.6)
$lang["No release of ultimate Z is published on GitHub yet."] = "GitHub'da henüz yayınlanmış bir ultimate Z sürümü yok.";
$lang["The signature of the package is not valid. Nothing was installed."] = "Paketin imzası geçerli değil. Hiçbir şey kurulmadı.";
$lang["This link is not valid or has expired."] = "Bu bağlantı geçersiz veya süresi dolmuş.";
$lang["Change my password"] = "Şifremi değiştir";
$lang["ultimate Z %s is available. You have %s."] = "ultimate Z %s yayında. Sizdeki sürüm: %s.";
$lang["ultimate Z is updated from %s to %s."] = "ultimate Z %s sürümünden %s sürümüne güncellendi.";
$lang["ultimate Z is up to date."] = "ultimate Z güncel.";
$lang["Test e-mail"] = "Deneme e-postası";
$lang["The e-mail settings of your site work."] = "Sitenizin e-posta ayarları çalışıyor.";
$lang["A test e-mail has been sent to %s."] = "%s adresine deneme e-postası gönderildi.";
$lang["Installed version"] = "Kurulu sürüm";
$lang["Updates come from the signed releases of ultimate Z on GitHub. Your theme, uploads and settings are kept, and the replaced files are backed up in _config/update."] = "Güncellemeler ultimate Z'nin GitHub'daki imzalı sürümlerinden gelir. Temanız, yüklediğiniz dosyalar ve ayarlarınız korunur; değiştirilen dosyalar _config/update klasörüne yedeklenir.";
$lang["Check for updates"] = "Güncellemeleri kontrol et";
$lang["E-mail"] = "E-posta";
$lang["The SMTP server that sends the e-mails of your site (password renewal, orders). Without a server, the mail function of your hosting is used."] = "Sitenizin e-postalarını (şifre yenileme, siparişler) gönderen SMTP sunucusu. Sunucu girilmezse hostinginizin mail fonksiyonu kullanılır.";
$lang["SMTP Server"] = "SMTP Sunucusu";
$lang["Port"] = "Port";
$lang["None"] = "Yok";
$lang["Saved, leave empty to keep it"] = "Kayıtlı, değiştirmek istemiyorsanız boş bırakın";
$lang["Sender E-mail"] = "Gönderen E-posta";
$lang["Sender Name"] = "Gönderen Adı";
$lang["Send a test e-mail to me"] = "Bana deneme e-postası gönder";

# template folders (0.4.7)
$lang["Each template is a folder in _templates. Give it a name you can recognise; the folder is renamed with it."] = "Her şablon _templates içinde bir klasördür. Tanıyabileceğiniz bir ad verin; klasörün adı da onunla değişir.";
$lang["Folder"] = "Klasör";
$lang["Rename"] = "Yeniden adlandır";
$lang["You do not have permission for this."] = "Bunun için yetkiniz yok.";
$lang["Use 2-40 small letters, numbers, \"-\" or \"_\", starting with a letter."] = "Harfle başlayan, 2-40 karakterlik küçük harf, rakam, \"-\" veya \"_\" kullanın.";
$lang["A folder with this name already exists."] = "Bu adda bir klasör zaten var.";
$lang["The folder cannot be renamed. Give the web server write permission to _templates."] = "Klasörün adı değiştirilemedi. Web sunucusuna _templates için yazma izni verin.";
$lang["The folder cannot be created."] = "Klasör oluşturulamadı.";
$lang["The folder name cannot be saved."] = "Klasör adı kaydedilemedi.";

# default site theme (0.4.7)
$lang["Add an address on your account page first."] = "Önce hesap sayfanızdan bir adres ekleyin.";
$lang["Address"] = "Adres";
$lang["Address (line 2)"] = "Adres (2. satır)";
$lang["Addresses"] = "Adresler";
$lang["Already a member?"] = "Zaten üye misiniz?";
$lang["Buy now"] = "Hemen al";
$lang["Check-in"] = "Giriş";
$lang["Check-out"] = "Çıkış";
$lang["Checkout"] = "Ödeme";
$lang["Choose a product first."] = "Önce bir ürün seçin.";
$lang["Complete"] = "Tamamlayın";
$lang["Create an account"] = "Hesap oluştur";
$lang["Favorite"] = "Favori";
$lang["Forgot"] = "Unuttunuz";
$lang["Home, Work …"] = "Ev, İş …";
$lang["Log in to see your orders."] = "Siparişlerinizi görmek için giriş yapın.";
$lang["Make a reservation"] = "Rezervasyon yap";
$lang["Message"] = "Mesaj";
$lang["My Account"] = "Hesabım";
$lang["New"] = "Yeni";
$lang["New Address"] = "Yeni Adres";
$lang["New message from the website"] = "Web sitesinden yeni mesaj";
$lang["No details yet."] = "Henüz ayrıntı yok.";
$lang["No payment method is active."] = "Etkin bir ödeme yöntemi yok.";
$lang["Payment"] = "Ödeme";
$lang["Place the order"] = "Siparişi ver";
$lang["Price"] = "Fiyat";
$lang["Profile"] = "Profil";
$lang["See more"] = "İncele";
$lang["Send the link"] = "Bağlantıyı gönder";
$lang["Thank you!"] = "Teşekkürler!";
$lang["Total"] = "Toplam";
$lang["Welcome back. Log in to see your orders and your account."] = "Tekrar hoş geldiniz. Siparişlerinizi ve hesabınızı görmek için giriş yapın.";
$lang["Write your e-mail address. We send you a link to choose a new password."] = "E-posta adresinizi yazın. Yeni şifre belirlemeniz için bir bağlantı gönderelim.";
$lang["You have no orders yet."] = "Henüz siparişiniz yok.";
$lang["You have no saved addresses."] = "Kayıtlı adresiniz yok.";
$lang["Your Details"] = "Bilgileriniz";
$lang["Your payment has been received."] = "Ödemeniz alındı.";
$lang["an account"] = "bir hesap";
$lang["failed"] = "başarısız";
$lang["not found"] = "bulunamadı";
$lang["or continue as a new customer:"] = "ya da yeni müşteri olarak devam edin:";
$lang["password"] = "şifre";
$lang["your order"] = "siparişinizi";
$lang["your password?"] = "şifrenizi mi?";
$lang["Site Theme"] = "Site Teması";
$lang["Use as site theme"] = "Site teması yap";
$lang["Template not found."] = "Şablon bulunamadı.";
$lang["The site theme is used by the account pages; the pages that used the old site theme move to it."] = "Site teması hesap sayfalarında kullanılır; eski site temasını kullanan sayfalar da ona geçer.";
$lang["Membership"] = "Üyelik";
$lang["Visitors can sign up, log in and see their account on the site. The account link appears in the menu of the site."] = "Ziyaretçiler sitede üye olabilir, giriş yapabilir ve hesaplarını görebilir. Hesap bağlantısı sitenin menüsünde görünür.";
$lang["Enable membership"] = "Üyeliği aç";
$lang["Disable membership"] = "Üyeliği kapat";

# Applications (0.4.8)
$lang["App Store"] = "Uygulama Mağazası";
$lang["Applications"] = "Uygulamalar";
$lang["Manage the applications in your admin panel."] = "Yönetim panelinizdeki uygulamaları yönetin.";
$lang["Required application"] = "Zorunlu uygulama";
$lang["Enable"] = "Etkinleştir";
$lang["Disable"] = "Devre dışı bırak";
$lang["Enabled"] = "Etkin";
$lang["Disabled"] = "Devre dışı";
$lang["Application not found."] = "Uygulama bulunamadı.";
$lang["This application is required."] = "Bu uygulama zorunludur.";
$lang["Dashboard"] = "Gösterge Paneli";
$lang["Pages"] = "Sayfalar";
$lang["Categories"] = "Kategoriler";
$lang["Design"] = "Tasarım";
$lang["Media"] = "Medya";
$lang["Users"] = "Kullanıcılar";
$lang["Preferences"] = "Seçenekler";
$lang["Builds"] = "Geliştirmeler";
$lang["Invalid application request."] = "Geçersiz uygulama isteği.";
$lang["Application could not be updated."] = "Uygulama güncellenemedi.";

$lang["Overview"] = "Genel Bakış";
$lang["System & Updates"] = "Sistem ve Güncellemeler";

$lang["Order List"] = "Sipariş Listesi";
$lang["Reservation List"] = "Rezervasyon Listesi";

# Portable application packages (0.4.9)
$lang["Application ZIP"] = "Uygulama ZIP Paketi";
$lang["Install Application"] = "Uygulama Yükle";
$lang["Application"] = "Uygulama";
$lang["Library"] = "Kütüphane";
$lang["Application installed. Enable it when ready."] = "Uygulama kuruldu. Hazır olduğunuzda etkinleştirin.";
$lang["Application upload failed. Check the server upload limit."] = "Uygulama yüklenemedi. Sunucunun dosya yükleme sınırını kontrol edin.";
$lang["Invalid application manifest."] = "Geçersiz uygulama tanımı.";
$lang["An application with this ID is already installed."] = "Bu kimliğe sahip bir uygulama zaten kurulu.";
$lang["All"] = "Tümü";
$lang["Libraries"] = "Kütüphaneler";
$lang["Core library"] = "Çekirdek kütüphanesi";
$lang["Filter applications"] = "Uygulamaları filtrele";
$lang["Bundled"] = "Birlikte gelen";

# Shared table property filters
$lang["Field"] = "Alan";
$lang["Condition"] = "Koşul";
$lang["Add filter"] = "Filtre ekle";
$lang["Clear filters"] = "Filtreleri temizle";
$lang["Remove filter"] = "Filtreyi kaldır";
$lang["Choose a value"] = "Değer seçin";
$lang["equals"] = "eşittir";
$lang["does not equal"] = "eşit değildir";
$lang["contains"] = "içerir";
$lang["starts with"] = "ile başlar";
$lang["greater than / after"] = "büyüktür / sonra";
$lang["at least / on or after"] = "en az / tarih ve sonrası";
$lang["less than / before"] = "küçüktür / önce";
$lang["at most / on or before"] = "en çok / tarih ve öncesi";
$lang["is empty"] = "boş";
$lang["is not empty"] = "boş değil";
$lang["External Link"] = "Harici Bağlantı";
$lang["Available"] = "Kullanılabilir";
$lang["File Extension"] = "Dosya Uzantısı";
$lang["Type"] = "Tür";
$lang["Apply filter"] = "Filtreyi uygula";

# Notifications and translation management
$lang["Notifications"] = "Bildirimler";
$lang["Notification history"] = "Bildirim geçmişi";
$lang["Your notifications are saved here."] = "Bildirimleriniz burada saklanır.";
$lang["Mark all as read"] = "Tümünü okundu işaretle";
$lang["Mark as read"] = "Okundu işaretle";
$lang["Read"] = "Okundu";
$lang["Unread"] = "Okunmadı";
$lang["Open source page"] = "Kaynak sayfayı aç";
$lang["No notifications yet."] = "Henüz bildirim yok.";
$lang["success"] = "Başarılı";
$lang["error"] = "Hata";
$lang["warning"] = "Uyarı";
$lang["info"] = "Bilgi";
$lang["Translations"] = "Çeviriler";
$lang["PHP defaults are preserved. Your changes override them."] = "PHP dosyalarındaki varsayılanlar korunur. Değişiklikleriniz bunların yerine kullanılır.";
$lang["Add translation"] = "Çeviri ekle";
$lang["Restore language defaults"] = "Bu dili varsayılana döndür";
$lang["Translation key"] = "Çeviri anahtarı";
$lang["Default value"] = "Varsayılan değer";
$lang["Current value"] = "Geçerli değer";
$lang["Custom translation"] = "Yeni çeviri";
$lang["Overridden"] = "Özelleştirilmiş";
$lang["Edit translation"] = "Çeviriyi düzenle";
$lang["Restore default"] = "Varsayılana döndür";
$lang["Restore defaults"] = "Varsayılanlara dön";
$lang["This removes overrides and custom keys for this language. PHP defaults stay unchanged."] = "Bu dildeki özelleştirmeler ve yeni anahtarlar kaldırılır. PHP dosyalarındaki varsayılanlar korunur.";
$lang["Use this key in templates with the zThis tag."] = "Bu anahtarı şablonlarda zThis etiketiyle kullanabilirsiniz.";
$lang["Translation saved."] = "Çeviri güncellendi.";
$lang["Language"] = "Dil";
$lang["Default"] = "Varsayılan";
$lang["An application runs its own PHP code with the full rights of your site: it can read and change every page, user and order. Its code is not signed or checked. Install only applications whose author you trust."] = "Bir uygulama kendi PHP kodunu sitenizin tüm yetkileriyle çalıştırır: her sayfayı, kullanıcıyı ve siparişi okuyup değiştirebilir. Kodu imzalanmaz ve denetlenmez. Yalnızca yazarına güvendiğiniz uygulamaları kurun.";
$lang["I trust the author of this application"] = "Bu uygulamanın yazarına güveniyorum";
$lang["Confirm that you trust the author of this application before installing it."] = "Kurmadan önce bu uygulamanın yazarına güvendiğinizi onaylayın.";
$lang["Add New Product"] = "Yeni Ürün Ekle";
$lang["Traffic"] = "Trafik";
$lang["Page Views"] = "Sayfa Görüntüleme";
$lang["Unique Visitors"] = "Tekil Ziyaretçi";
$lang["Daily Average Views"] = "Günlük Ortalama Görüntüleme";
$lang["Views per Visitor"] = "Ziyaretçi Başına Görüntüleme";
$lang["Most Viewed Page"] = "En Çok Görüntülenen Sayfa";
$lang["views"] = "görüntüleme";
$lang["Users and Content"] = "Üyeler ve İçerik";
$lang["New Users"] = "Yeni Üyeler";
$lang["New Pages"] = "Yeni Sayfalar";
$lang["Published Pages"] = "Yayındaki Sayfalar";
$lang["in total"] = "toplam";
$lang["Sales"] = "Satışlar";
$lang["Revenue"] = "Ciro";
$lang["Average Order Value"] = "Ortalama Sipariş Tutarı";
$lang["Payments Received"] = "Alınan Ödemeler";
$lang["Customers"] = "Müşteriler";
$lang["Conversion Rate"] = "Dönüşüm Oranı";
$lang["orders per unique visitor"] = "tekil ziyaretçi başına sipariş";
$lang["New Products"] = "Yeni Ürünler";
$lang["Total Products"] = "Toplam Ürün";
$lang["Today"] = "Bugün";
$lang["Yesterday"] = "Dün";
$lang["Last 7 days"] = "Son 7 gün";
$lang["Last 30 days"] = "Son 30 gün";
$lang["Last 90 days"] = "Son 90 gün";
$lang["This month"] = "Bu ay";
$lang["Last month"] = "Geçen ay";
$lang["This year"] = "Bu yıl";
$lang["All time"] = "Tüm zamanlar";
$lang["Date Range"] = "Tarih Aralığı";
$lang["Apply"] = "Uygula";
$lang["From"] = "Başlangıç";
$lang["To"] = "Bitiş";
$lang["days"] = "gün";
$lang["Previous period"] = "Önceki dönem";
$lang["vs previous period"] = "önceki döneme göre";
$lang["Views and Visitors"] = "Görüntüleme ve Ziyaretçiler";
$lang["Visitors"] = "Ziyaretçiler";
$lang["Views by Weekday"] = "Haftanın Günlerine Göre Görüntüleme";
$lang["Orders and Revenue"] = "Siparişler ve Ciro";
$lang["Order Statuses"] = "Sipariş Durumları";
$lang["Payment Methods"] = "Ödeme Yöntemleri";
$lang["Top Pages"] = "En Çok Görüntülenen Sayfalar";
$lang["Best-selling Products"] = "En Çok Satan Ürünler";
$lang["Top Customers"] = "En İyi Müşteriler";
$lang["Latest Users"] = "Son Üyeler";
$lang["No data for this period."] = "Bu dönem için veri yok.";
$lang["Columns"] = "Sütunlar";
$lang["Default columns"] = "Varsayılan sütunlar";
$lang["Created"] = "Oluşturulma";
$lang["Security warning"] = "Güvenlik uyarısı";
$lang["The files of the applications (_apps) can be opened from the web. The web server does not read .htaccess: add the nginx rules from the README (nginx and Plesk)."] = "Uygulamaların dosyaları (_apps) internetten açılabiliyor. Web sunucusu .htaccess dosyasını okumuyor: README'deki nginx kurallarını (nginx and Plesk bölümü) ekleyin.";
