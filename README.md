<div align="center">

# 📡 BSC Custom Transaction Tracking Dashboard

**Track wallet and token transactions on BNB Smart Chain in real time — with alerts, reports and CSV export.**

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![BNB Chain](https://img.shields.io/badge/BNB%20Smart%20Chain-BEP--20-F0B90B?style=flat-square&logo=binance&logoColor=black)
![Alchemy](https://img.shields.io/badge/Webhooks-Alchemy-363FF9?style=flat-square)

Built by **[Worldxgrowth](https://worldxgrowth.com)** — Software Development Agency

</div>

---

## ✨ Features

- 📊 **Dashboard** — today / yesterday / weekly totals of tokens sent and received
- 👛 **Wallet tracking** — monitor your own wallet addresses and their token flow
- 🔔 **Live webhooks** — incoming transactions pushed instantly via Alchemy address-activity webhooks
- 📧 **Email alerts** — add multiple alert emails, switch each one on/off from Settings
- 🧾 **Activity log** — filter by token, chain and type, then **export to CSV**
- 🔐 **Secure login** — user registration, login and protected admin pages

## 🧰 Tech stack

| Layer | Technology |
|---|---|
| Backend | Laravel 10, PHP 8.1+ |
| Database | MySQL |
| Blockchain | BNB Smart Chain (BEP-20), Alchemy webhooks |
| Frontend | Blade templates, Vite |

## 🚀 Getting started

```bash
git clone https://github.com/WorldxGrowth/bsc-chain-custom-tx-tracking-dashboard.git
cd bsc-chain-custom-tx-tracking-dashboard

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
# set your DB_* values in .env, then:
php artisan migrate
php artisan serve
```

Point your Alchemy address-activity webhook to:

```
https://<your-domain>/api/v2/webhooks/alchemy
```

## 📁 Main pages

| Route | Page |
|---|---|
| `/dashboard` | Overview & totals |
| `/wallets` | Wallet-wise statistics |
| `/activity` | Transaction history + CSV export |
| `/settings` | Alert email management |

---

<div align="center">

### 💼 Need a custom blockchain dashboard, wallet or payment gateway?

<a href="https://worldxgrowth.com"><img src="https://img.shields.io/badge/Website-worldxgrowth.com-1565C0?style=for-the-badge" alt="Website" /></a>
<a href="mailto:worldxgrowth@gmail.com"><img src="https://img.shields.io/badge/Email-worldxgrowth@gmail.com-D14836?style=for-the-badge&logo=gmail&logoColor=white" alt="Email" /></a>

</div>
