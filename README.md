<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# 📚 Library Reservation API

یک پروژه ساده برای مدیریت کتاب‌ها و رزرو کتابخانه با استفاده از **Laravel API**

---

## 🚀 اجرای پروژه (Run Project)

```bash
php artisan migrate
php artisan db:seed
```


---

## 📌 مسیرهای API (Routes)

### 📚 Books
| متد | Route                | توضیح |
|-----|----------------------|-------|
| GET | `/api/books`         | نمایش همه کتاب‌ها |
| GET | `/api/books/exists`  | نمایش کتاب‌های موجود |
| GET | `/api/books/reserved`| نمایش کتاب‌های رزرو شده |
| GET | `/api/book/{barcode}`| نمایش کتاب با بارکد مشخص |

### 📖 Reservation
| متد  | Route         | پارامترها              | توضیح |
|------|---------------|------------------------|-------|
| POST | `/api/reserve`| `user_id`, `barcode`   | رزرو کتاب با بارکد مشخص |
| POST | `/api/return` | `user_id`, `barcode`   | بازگرداندن کتاب با بارکد مشخص |
| POST | `/api/renew`  | `user_id`, `barcode`   | تمدید کتاب به مدت ۷ روز بعد از الان |

---

