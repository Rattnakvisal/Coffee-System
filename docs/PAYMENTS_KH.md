# ការទូទាត់សម្រាប់ POS នៅកម្ពុជា

## Cash / សាច់ប្រាក់

- បញ្ចូល USD ឬ KHR ឬទាំងពីរ ក្នុងប្រអប់ Cash received។ ប្រាក់ដែលនៅខ្វះ និងប្រាក់អាប់នឹងគណនាភ្លាមៗ។
- `Exact USD` និង `Exact riel` កំណត់ចំនួនទឹកប្រាក់គ្រប់សរុប។ ប៊ូតុង $5, $10, ៛10,000 និង ៛20,000 ជួយបញ្ចូលរហ័ស។
- ជ្រើស KHR ឬ USD សម្រាប់ប្រាក់អាប់។ តម្លៃបង្ហាញជារូបិយប័ណ្ណផ្សេងគឺជាតម្លៃស្មើប៉ុណ្ណោះ។
- ប្រព័ន្ធប្រៀបធៀបប្រាក់ទទួលដោយ integer arithmetic មុនបង្គត់ ដើម្បីកុំឱ្យប្រាក់មិនគ្រប់ក្លាយជាគ្រប់ពេលប្ដូរទៅ USD។
- USD អនុញ្ញាត 2 ខ្ទង់ទសភាគ។ KHR ប្រើចំនួនគត់។ សរុប KHR បង្គត់ឡើងទៅ 1 រៀល និងប្រាក់អាប់ KHR បង្គត់ចុះទៅ 1 រៀល។ មិនមានការបង្គត់តាមក្រដាសប្រាក់ 100 រៀលដោយស្វ័យប្រវត្តិទេ។

## Bakong KHQR ស្វ័យប្រវត្តិ

1. Check-in នៅទំព័រ Attendance រួចបន្ថែមផលិតផលទៅក្នុងកន្ត្រក។
2. ជ្រើស **KHQR** និង USD ឬ KHR។ ពិនិត្យទឹកប្រាក់ រួចចុច **Generate KHQR**។ តម្លៃ និងអត្រាប្ដូរប្រាក់ត្រូវបានកំណត់ដោយ server។
3. ឱ្យអតិថិជនស្កេន QR ក្នុងរយៈពេល ៣ នាទី។ បើកទំព័រ Cashier ទុក។ ប្រព័ន្ធពិនិត្យជាមួយ Bakong ប្រហែលរៀងរាល់ ៣ វិនាទី។ បើ refresh ក្នុង session ដដែល ប្រព័ន្ធបន្តពិនិត្យ QR ចាស់។
4. រង់ចាំសារ **បានទទួលប្រាក់ · Bakong verified** និងលេខ order។ ប្រព័ន្ធផ្ទៀងផ្ទាត់គណនីទទួល រូបិយប័ណ្ណ ចំនួនប្រាក់ និង transaction hash រួចរក្សាទុក order និងចំណូលតែមួយដង។ ពិនិត្យ reference នៅ **Order History**។

### បើមានបញ្ហា

- ពេលមាន QR កំពុងរង់ចាំ ប្រព័ន្ធផ្អាកការកែប្រែកន្ត្រក និងការប្ដូរវិធីបង់ប្រាក់។ ចុច **Cancel payment** តែពេលប្រាកដថាអតិថិជនមិនបានបង់។ Server ពិនិត្យម្តងចុងក្រោយមុនបិទ។ ការបិទនៅ POS មិនអាចលុប QR ដែលអតិថិជនបានថតទុក ឬបង្វិលប្រាក់បានទេ។
- បើដាច់អ៊ីនធឺណិត ឬ Bakong មិនឆ្លើយ សូមចុច **Retry verification**។ បើ token ផុតកំណត់ សូមប្ដូរ token លើ server រួចរត់ `php artisan config:clear`។
- ការពិនិត្យស្វ័យប្រវត្តិដំណើរការពេលទំព័រ Cashier បើក។ បើ session ផុតកំណត់ ឬធនាគារកាត់ប្រាក់ក្រោយពេល QR ផុតកំណត់ ឬបិទរួច សូមផ្ទៀងផ្ទាត់ប្រវត្តិគណនីហាងជាមួយ Order History មុនស្នើឱ្យអតិថិជនបង់ម្ដងទៀត។

## ការកំណត់សម្រាប់ម៉ាស៊ីនថ្មី

```dotenv
POS_KHR_PER_USD=4000
POS_CARD_ENABLED=false
BAKONG_ENVIRONMENT=production
BAKONG_API_TOKEN=
BAKONG_ACCOUNT_ID=
BAKONG_MERCHANT_NAME=
BAKONG_MERCHANT_CITY="Phnom Penh"
BAKONG_CURRENCY=USD
```

បញ្ចូល token និងព័ត៌មានគណនីពិតក្នុង `.env` លើ server ប៉ុណ្ណោះ។ កុំដាក់ token ក្នុង JavaScript, `VITE_*` ឬ Git។ `production` ជាបរិស្ថានទទួលប្រាក់ពិត។ សម្រាប់សាកល្បង ប្រើ `sit` ជាមួយគណនី និង token សាកល្បង។ `BAKONG_CURRENCY` ជារូបិយប័ណ្ណដែលជ្រើសជាមុន។

ប្រព័ន្ធប្រើ Individual KHQR ជាមួយ Bakong Account ID។ បើធនាគារផ្ដល់ Merchant ID និង Acquiring Bank សូមបំពេញ `BAKONG_MERCHANT_ID` និង `BAKONG_ACQUIRING_BANK` ទាំងពីរដើម្បីប្រើ Merchant KHQR។

```powershell
composer install
npm ci
php artisan config:clear
php artisan migrate
npm run build
```

ពេលមាន token ឬ Account ID ប្រព័ន្ធបិទការបញ្ជាក់ KHQR ដោយដៃ។ បើទាំងពីរទទេ អាចប្រើរូប QR របស់ធនាគារ តាម `POS_KHQR_USD_IMAGE` និង `POS_KHQR_KHR_IMAGE` ឬ QR stand។ ក្នុងករណីនេះ cashier ត្រូវពិនិត្យប្រវត្តិធនាគារ បញ្ចូល reference និងធីកបញ្ជាក់។ Card ត្រូវការ `POS_CARD_ENABLED=true` និងការបញ្ជាក់ដោយដៃ។

## ឯកសារ និងទិន្នន័យ

- `app/Services/Payments/Bakong/KhqrGenerator.php` បង្កើត QR ហើយ `BakongClient.php` ទាក់ទង [Bakong Open API របស់ NBC](https://bakong.nbc.gov.kh/download/KHQR/integration/Bakong%20Open%20API%20Document.pdf) តាម `POST /v1/check_transaction_by_md5`។
- `app/Http/Controllers/Cashier/BakongPaymentController.php` គ្រប់គ្រងការចាប់ផ្តើម ពិនិត្យ បិទ និងបញ្ចប់ការលក់។ តារាង `bakong_payments` រក្សាទុកកន្ត្រកនៅពេលបង្កើត QR ស្ថានភាព និងលេខ order។ Transaction hash មាន unique index។
- `resources/views/cashier/sidebar/payments/` និង `resources/js/payments/bakong.js` បង្ហាញ QR និងពិនិត្យស្ថានភាព។ QR ត្រូវបានគូរនៅក្នុង browser។
- `orders.payment_details` រក្សាទុករូបិយប័ណ្ណ ចំនួនប្រាក់ អត្រាប្ដូរប្រាក់ reference និងពេលបញ្ជាក់។ របាយការណ៍ និងចំណូលនៅតែគិតជា USD។
- `php artisan test --filter=BakongPaymentTest` ប្រើទិន្នន័យសាកល្បង និងចម្លើយ API ក្លែង។
