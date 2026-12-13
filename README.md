# BirimDonusturucu
Ölçüm birimlerini birbirlerine dönüştürür. Sıcaklık, kütle, uzunluk ve veri birimlerini dönüştürebilir. Sağ tarafta dönüşüm geçmişi bulunur. Geçmişteki dönüşümler sağ taraflarındaki "sil" linkine tıklayarak silenebilir.

Her kullanıcının kendine ait dönüştürme geçmişi vardır. Ayrıca kullanıcının seçtiği birimler kaydedilir.

# MySQL
MySQL'de "**birimdonusturucu**" adlı bir veritabanı ve "**kullanicilar**" ve "**donusturmegecmisi**" adında iki tane tablo yapın.

**donusturmegecmisi** tablosu:

| Kolon Adı   | Veri Tipi    |
| ----------- | ------------ |
| kullaniciID | int(11)      |
| donusturme  | varchar(100) |
| tarih       | datetime     |
 
**kullanicilar** tablosu:

| Kolon Adı   | Veri Tipi      | Özellik
| ----------- | -------------- | - |
| kullaniciID | int(11)        | PK 
| kullaniciAdi| varchar(50)    | UQ
| kullaniciSifre| varchar(500) |

### Giriş
Veritabanında kullanıcı adı `emre` ve `$2y$04$EQbP/0X4f9tyPEzH/GIffOBK/dExpSTCQJQUdjFbpyzPXOi3fe0sq` şifreli bir kullanıcı ekleyin.

Giriş sayfasında kullanıcı adı olarak "emre" ve şifre olarak "1234" girin.
