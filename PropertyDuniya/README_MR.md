# PropertyDuniya – स्थापना मार्गदर्शक (मराठी)

ही नवीन PHP + MySQL आधारित Property Marketplace वेबसाइट आहे. ती PHP 8.1+ आणि MySQL 5.7+/MariaDB 10.4+ साठी तयार केली आहे.

## ZIP मध्ये काय आहे?
- Homepage, Buy/Rent/Commercial listings, filters आणि property details
- User registration/login, owner/agent property posting
- अनेक फोटो अपलोड (प्रति फोटो 5 MB, जास्तीत जास्त 8)
- Favourite save, dashboard आणि admin approval panel
- Call, WhatsApp, Email, Maps आणि social top bar
- MySQL schema आणि one-time setup wizard

## Windows 11 + XAMPP वर Run कसे करायचे
1. ZIP Extract करा. `PropertyDuniya` नावाचा Folder मिळेल.
2. XAMPP Control Panel उघडा. Apache आणि MySQL समोर **Start** क्लिक करा.
3. `C:\xampp\htdocs\` मध्ये `PropertyDuniya` Folder Copy करा. अंतिम Path: `C:\xampp\htdocs\PropertyDuniya\`.
4. Browser मध्ये `http://localhost/phpmyadmin` उघडा.
5. **New** क्लिक करून Database नाव `propertyduniya` द्या आणि Collation `utf8mb4_unicode_ci` निवडा. Create करा.
6. Browser मध्ये `http://localhost/PropertyDuniya/setup.php` उघडा.
7. Database Host `localhost`, Database Name `propertyduniya`, Username `root`, Password (XAMPP default असल्यास रिकामे) भरा.
8. Admin Name, Admin Email आणि स्वतःचा किमान 12 अक्षरांचा मजबूत Password भरा. **Install PropertyDuniya** क्लिक करा.
9. Installation पूर्ण झाल्यावर `http://localhost/PropertyDuniya/` उघडा. Admin म्हणून Login करा. Admin Panel: `http://localhost/PropertyDuniya/admin/`.
10. Setup यशस्वी झाल्यावर सुरक्षिततेसाठी `setup.php` delete करा किंवा त्याचे नाव बदला.

## Hostinger वर Upload करण्याआधी
1. Hostinger hPanel मध्ये नवीन Website/Domain साठी स्वतंत्र document root निवडा. आधीच्या दोन Websites च्या folders मध्ये बदल करू नका.
2. त्या नवीन website च्या `public_html` मध्ये ZIP upload करून Extract करा (किंवा स्वतंत्र document root वापरा).
3. hPanel → Databases → MySQL Database मध्ये नवीन Database आणि User तयार करा; password सुरक्षित ठेवा.
4. `https://your-domain/setup.php` उघडून Hostinger ने दिलेले Database Host/Name/User/Password भरा. Host बहुतेक वेळा `localhost` नसू शकतो; hPanel मधील अचूक Host वापरा.
5. Setup नंतर `setup.php` delete करा. SSL/HTTPS सुरू करा आणि Website तपासा.

## महत्त्वाच्या नोंदी
- तुझ्या जुन्या Websites किंवा Domain DNS मध्ये कोणताही बदल या ZIP मधून होत नाही.
- Contact top bar मध्ये दिलेले Call, WhatsApp आणि Email आधीच सेट आहेत. Maps लिंक दिलेल्या Badlapur पत्त्याच्या शोधावर जाते. Instagram/Facebook/YouTube सध्या generic profile links आहेत; तुझे खरे URLs मिळाल्यावर बदल.
- सुरुवातीला कोणतीही sample listing live दाखवलेली नाही. पहिली listing owner account मधून पोस्ट कर; admin approval नंतरच ती सार्वजनिक होईल.
- Email verification, password reset email, online payments, paid ads, moderation queue logs आणि Marathi/Hindi translation हे पुढील टप्प्यात जोडायचे आहेत.
- फोटो upload करण्यासाठी `uploads/` folder ला hosting वर write permission आवश्यक आहे. साधारण 755 वापरा; गरज पडल्यास Hostinger support च्या मार्गदर्शनाने योग्य permission द्या.
- Admin password विसरू नये; सुरक्षित password manager मध्ये जतन करा.

## Troubleshooting
- `Database connection failed`: MySQL सुरू आहे का, database/user/password अचूक आहेत का तपासा.
- 404: Folder `htdocs/PropertyDuniya` मध्ये आहे का आणि URL मध्ये folder नाव अचूक आहे का तपासा.
- फोटो upload होत नाही: PHP `file_uploads`, `upload_max_filesize` आणि `post_max_size` सेटिंग तपासा; uploads folder writable आहे का पाहा.
- Apache सुरू होत नाही: Skype/IIS/इतर service Port 80 वापरत नाही ना ते तपासा.
