# 🚀 Moon Launchpad

A full-stack **crypto token creator & launchpad** built with **Laravel 13**, **Vue 3**, **Inertia.js v2**, **Tailwind CSS**, and **MySQL**.

Users can design ERC-20 tokens, preview real OpenZeppelin v5 Solidity smart contracts live, configure tokenomics & vesting charts, launch presale / fair launch / bonding curve pools, connect MetaMask (or use a sandbox Demo Wallet), and track everything inside a creator dashboard.

---

## ✨ Key Features

- **4-Step Token Creator Wizard** (`/tokens/create`):
  - Identity, chain selector (7 EVM networks including Ethereum, BSC, Base, Arbitrum, Polygon, Sepolia & BSC Testnet), logo upload or gradient avatar, social links.
  - Supply & decimals, contract templates (`Standard`, `Mintable`, `Burnable`, `Taxable`), Pausable switch, Anti-Whale Max Wallet & Max Tx limits, capped buy/sell taxes.
  - Interactive Tokenomics Allocation builder totaling 100% with live hoverable SVG Donut Chart.
  - Optional Launch Pool setup (Presale, Fair Launch, Bonding Curve) with soft/hard caps, contribution limits, LP %, and lock duration.
- **Live OpenZeppelin v5 Solidity Generator**:
  - Instant client-side preview (`resources/js/composables/useSolidityPreview.js`) matching the backend generator (`app/Services/SolidityGeneratorService.php`).
  - Copy or download `.sol` files directly from `/tokens/{slug}/solidity`.
- **Dual Launch Mode**:
  - **Simulated Sandbox**: Instant mock `0x` contract address, tx hash, and live pool contributions stored in MySQL (zero gas).
  - **On-Chain MetaMask Ready**: Connect via EIP-1193 (`window.ethereum`), switch/add networks, export Solidity for Remix/Hardhat, and record verified live deployments.
- **Explore Directory & Launchpad Pools** (`/explore`, `/launches`):
  - Search by name/symbol/address, filter by network, status, or contract type, and sort by market cap, volume, holders, launch score, or newest.
- **Creator & Investor Dashboard** (`/dashboard`):
  - Portfolio summary metrics, created tokens management (deploy draft, download `.sol`, delete draft), and contribution history.
- **JSON REST API** (`/api/*`):
  - `GET /api/chains`, `GET /api/tokens`, `GET /api/tokens/{slug}`, `GET /api/tokens/{slug}/solidity`, `GET /api/pools`.

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 13 (PHP 8.2+) |
| Frontend | Vue 3 (Composition API) + Inertia.js v2 |
| Styling | Tailwind CSS 3 + Lucide Vue Next |
| Build Tool | Vite 6 |
| Database | MySQL 8.0 / MariaDB 10.6+ |
| Web3 | EIP-1193 MetaMask Composable + OpenZeppelin v5 Solidity Generator |

---

## 🚀 Setup & Run Instructions

> **Note:** On this machine, Node.js is already installed and frontend assets are built into `public/build`. PHP, Composer, and MySQL are needed to run the Laravel backend.

### Option A: Windows (Laragon / XAMPP / winget)

1. Install **PHP 8.2+**, **Composer**, and **MySQL** (or install **Laragon** which bundles all three).
   - Via `winget`:
     ```powershell
     winget install PHP.PHP.8.3
     winget install Oracle.MySQL
     ```
   - Or download **Composer** from https://getcomposer.org/download/
2. Create the MySQL database:
   ```sql
   CREATE DATABASE moon_launchpad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Configure `.env` database credentials if needed:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=moon_launchpad
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Install PHP dependencies, generate key, migrate & seed, and run:
   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
5. (Optional for live hot-reload during development):
   ```powershell
   npm.cmd run dev
   ```
6. Open **http://localhost:8000**

### Option B: Docker Compose

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
docker compose exec app npm install && docker compose exec app npm run build
```

Then visit **http://localhost:8000** (MySQL runs on port `3306`, user `moon`, password `secret`, database `moon_launchpad`).

---

## ☁️ Production Hosting (Railway / Render / Fly.io)

This repo includes a production multi-stage [Dockerfile](Dockerfile), [docker/nginx-prod.conf](docker/nginx-prod.conf), [docker/start.sh](docker/start.sh), and [render.yaml](render.yaml).

### Deploy on Railway (Recommended for Laravel + MySQL)
1. Push this repository to GitHub.
2. Create a new project on **Railway** → **Deploy from GitHub Repo**.
3. Add a **MySQL** service in the same Railway project.
4. Set environment variables on the web service (reference Railway's MySQL variables):
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY=base64:...` (run `php artisan key:generate --show`)
   - `APP_URL=https://your-app.up.railway.app`
   - `LOG_CHANNEL=stderr`
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `RUN_SEED=true` (only for the very first deploy to populate chains + demo data, then set to `false`)
5. Railway automatically builds the `Dockerfile`, runs migrations, caches config/routes/views, and serves on `$PORT`.

### Deploy on Render
1. Push to GitHub and connect via **New → Blueprint** (uses `render.yaml`).
2. Supply your external MySQL credentials (e.g., Railway MySQL, PlanetScale, Aiven, or TiDB Serverless) and `APP_URL`.

---

## 🔑 Seeded Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Creator / Admin | `demo@moonlaunchpad.io` | `password123` |
| Investor / User | `alex@moonlaunchpad.io` | `password123` |

*(You can click **"Use Seeded Demo Account"** on `/login` to auto-fill credentials.)*

---

## 📁 Project Structure

```text
app/
├── Http/Controllers/      # Home, Explore, Token, LaunchPool, Dashboard, Wallet, Auth, API
├── Http/Middleware/       # HandleInertiaRequests (shares auth, chains, flash)
├── Http/Requests/         # Form validation requests
├── Models/                # User, Chain, Token, TokenAllocation, LaunchPool, Contribution, ActivityLog
└── Services/              # SolidityGeneratorService, TokenLaunchService
database/
├── migrations/            # MySQL-ready schema migrations
└── seeders/               # ChainSeeder + DatabaseSeeder (6 demo tokens, active pools, logs)
resources/js/
├── Components/            # TokenCard, TokenomicsChart, SolidityViewer, WalletModal, Badges, Toast
├── composables/           # useWallet (MetaMask + demo mode), useSolidityPreview, useToast
├── Layouts/               # AppLayout (glass navbar, footer, wallet modal, toasts)
├── Pages/                 # Home, Explore, Launches, Tokens/Create, Tokens/Show, Dashboard, Auth
└── utils/                 # Formatting & block explorer helpers
routes/
├── web.php                # Inertia web routes
└── api.php                # Public REST API routes
```

---

## 🗺 Roadmap for Real On-Chain Bytecode Deployment

The project currently generates OpenZeppelin v5 Solidity source code and integrates MetaMask wallet connection, network switching, and verified deployment recording (`contract_address` + `tx_hash`). To deploy bytecode directly from the browser:
1. Add a Hardhat/Foundry compilation service or `solc-js` worker returning ABI + bytecode.
2. Prompt MetaMask signing via `ethers` `ContractFactory.deploy(...)`.
3. Automatically save the mined `contract_address` and `tx_hash` to `POST /tokens/{slug}/record-deployment`.

> ⚠️ **Security Note:** Always perform an independent smart contract audit before deploying any token with real funds on mainnet.
