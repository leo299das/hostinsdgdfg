# Mine X Hosting — Laravel 12 Platform (Pre-Launch / Coming Soon)

Enterprise white, red, and black **Minecraft & KVM Cloud VPS hosting platform** built on **Laravel 12 + MySQL**. Currently configured in **Coming Soon Mode** with an open **Creator Engagement & Launch Waitlist** program until public ordering opens.

## Key Features
- **Coming Soon Mode (1-Click Toggle):** Pre-launch badges, banner, and paused public checkout — toggle live inside **Admin → Settings**.
- **Creator Engagement & Waitlist (`/creators`):** MySQL-backed creator/streamer partnership applications and early-access launch waitlist, managed under **Admin → Creators & Waitlist**.
- **Minecraft Video Showcase (`/minecraft`):** 4 lazy-loaded official Minecraft trailers, software compatibility strip, Budget & AMD Performance tiers.
- **E-Commerce Store & FamPay UPI Checkout:** Configurator, cart, promo coupons (`MINEX10`), Wallet & top-ups, live FamPay UPI QR / `upi://pay` deep-link, UTR & payment screenshot upload.
- **Manual Pterodactyl Provisioning:** No Pterodactyl API integration — staff manually create servers and enter `panel_url`, `panel_username`, `server_ip`, `server_port`, and notes.
- **Client Portal & Ticket System:** Services, invoices, wallet, profile, and tracked support tickets with file attachments.
- **RBAC + Kharchify Budgeting + Chart.js Admin Center (`/admin`):** `super_admin`, `finance`, `support`, and `client` roles; 4 live Chart.js graphs; monthly budgets, expenses, and CSV export.
- **Xylee AI Assistant (`POST /xylee/chat`):** Live MySQL-backed chat widget for player/mod RAM sizing, launch/creator info, FamPay guidance, promo codes, 7-hour refund/TOS policy, and account summaries.
- **Terms of Service & 7-Hour Refund Policy (`/refund-policy`):** All 8 TOS rules, 7-hour refund window, exclusions, and chargeback notice.
- **Mobile / Phone Ready:** Safe-area viewport (`viewport-fit=cover`), responsive layouts from `320px+`, iOS `16px` input sizing, Xylee mobile bottom-sheet.
- **SEO & AdSense Preserved:** Includes Google site verification meta and AdSense script.

## Deploy on Ubuntu VPS (22.04 / 24.04)

```bash
# 1. Clone repo on your VPS
sudo git clone https://github.com/leo299das/hostinsdgdfg.git /var/www/minexhosting
cd /var/www/minexhosting

# 2. Run automated installer (replace domain and strong DB password)
sudo bash deploy/vps-setup.sh yourdomain.com "STRONG_DB_PASSWORD"

# 3. Enable free HTTPS SSL
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### Updating Later on VPS
```bash
cd /var/www/minexhosting
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## Local Windows Launch (XAMPP)
Double-click `START_MINEX.bat` to start XAMPP MySQL and serve at `http://127.0.0.1:8000`.

## Seeded Demo Accounts (Change Passwords in Production!)
| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@minexhosting.com` | `Admin@12345` |
| Finance | `finance@minexhosting.com` | `Finance@12345` |
| Support | `support@minexhosting.com` | `Support@12345` |
| Client | `client@minexhosting.com` | `Client@12345` |

## Launch Checklist
1. Change all seeded account passwords.
2. Update your real **FamPay UPI ID** and **Discord Webhook URL** in **Admin → FamPay & Settings**.
3. Uncheck **Coming Soon Mode** in **Admin → FamPay & Settings** when ready to accept live orders.
