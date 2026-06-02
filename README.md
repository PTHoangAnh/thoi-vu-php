# He thong Tra cuu Lich thoi vu tinh Son La

Ung dung PHP MVC ho tro 3 nhom nguoi dung:
- Ba con nong dan (khong can dang nhap): tra cuu mua vu, cay trong, ky thuat, canh bao, thoi tiet theo don vi.
- Can bo ky thuat (can_bo): cap nhat cay trong, lich thoi vu, ky thuat cham soc, dang canh bao.
- Admin: quan ly tai khoan can bo, duyet noi dung, cau hinh nguong canh bao thoi tiet.

## Cong nghe va kien truc
- PHP MVC thu cong (Router + App dispatcher + BaseController + BaseModel)
- MySQL
- Bootstrap 5
- Open-Meteo API (thoi tiet thuc te theo vi do/kinh do)

## Cau truc module MVP
- Public:
  - Trang chu goi y theo thang va don vi
  - Tra cuu theo vu/mua
  - Tra cuu theo cay trong
  - Chi tiet cay: lich thoi vu + ky thuat + canh bao
  - Trang canh bao tong hop
- Can bo:
  - Dashboard
  - CRUD cay trong (gui duyet)
  - Them lich thoi vu (gui duyet)
  - Them ky thuat cham soc (gui duyet)
  - Dang canh bao nhanh
- Admin:
  - Dashboard thong ke duyet
  - Quan ly tai khoan can bo
  - Duyet/tra lai 3 nhom noi dung (cay, lich, ky thuat)
  - Cau hinh nguong canh bao thoi tiet

## Cai dat
1. Import schema
```bash
mysql -u root -p < database.sql
```

2. Chinh config database trong config/config.php
```php
'DB_HOST' => 'localhost',
'DB_NAME' => 'thoi_vu_db',
'DB_USER' => 'root',
'DB_PASS' => '',
```

3. Chay ung dung
- XAMPP: copy vao htdocs/thoi-vu-php va mo `http://localhost/thoi-vu-php`
- Hoac PHP built-in:
```bash
php -S localhost:8000 -t public
```

## Tai khoan mac dinh (seed)
- Admin: admin / password
- Can bo Moc Chau: canbo_mocchau / password
- Can bo Song Ma: canbo_songma / password

## Route chinh
- Public: `/`, `/tra-cuu/vu-mua`, `/tra-cuu/cay-trong`, `/cay-trong/{id}`, `/canh-bao`
- Auth: `/dang-nhap`, `/auth/login`, `/dang-xuat`
- Can bo: `/can-bo/dashboard`, `/can-bo/cay-trong`, `/can-bo/lich-thoi-vu`, `/can-bo/ky-thuat`, `/can-bo/canh-bao`
- Admin: `/admin/dashboard`, `/admin/can-bo`, `/admin/duyet-noi-dung`, `/admin/cau-hinh-thoi-tiet`
