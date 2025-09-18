# Şirket Ana Sayfa Projesi

Bu proje, PHP ve MySQL kullanarak bir şirket ana sayfası oluşturmak için hazırlanmıştır. Ana sayfa, markaları veritabanından dinamik olarak çeker ve listeler.

## Klasör Yapısı
- `assets/images`: Görseller
- `assets/css`: CSS dosyaları
- `.github`: Copilot talimatları
- `.vscode`: VSCode görevleri

## Kurulum
1. Bir MySQL veritabanı oluşturun ve aşağıdaki örnek tabloyu ekleyin.
2. `db.php` dosyasındaki veritabanı bağlantı ayarlarını güncelleyin.
3. Ana sayfa için `index.php` dosyasını kullanın.

## Örnek SQL Tablosu
```sql
CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  logo VARCHAR(255)
);
```

## Kullanım
- Ana sayfa: `index.php`
- Veritabanı bağlantısı: `db.php`
