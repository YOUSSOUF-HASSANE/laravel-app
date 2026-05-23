# CHAD PRID — Guide d'utilisation

## 🚀 Lancer le projet

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve
```
Puis ouvrir : **http://localhost:8000**

Ou via Laragon : **http://monprojet.test**

---

## 📸 Ajouter le logo

Copie ton fichier logo dans :
```
C:\laragon\www\monprojet\public\images\logo\logo.png
```
(ou `logo.jpg`) — il apparaîtra automatiquement dans la navbar, le hero et les factures.

---

## 👕 Ajouter les photos produits

### Méthode 1 — Via l'interface (recommandé)
1. Aller sur **http://localhost:8000/products**
2. Cliquer sur un produit → **Modifier**
3. Uploader la photo dans le champ "Photo du vêtement"
4. Sauvegarder

### Méthode 2 — Copie directe
Copie tes images dans :
```
C:\laragon\www\monprojet\storage\app\public\products\
```
Puis assigne-les via le formulaire d'édition.

---

## 🗂️ Pages disponibles

| Page | URL |
|------|-----|
| Vitrine | http://localhost:8000/ |
| Dashboard | http://localhost:8000/dashboard |
| Produits | http://localhost:8000/products |
| Clients | http://localhost:8000/clients |
| Factures | http://localhost:8000/invoices |
| Nouvelle facture | http://localhost:8000/invoices/create |

---

## 📦 Produits en base (10 articles à 180 DHS)

1. T-shirt Sweet Mama — Blanc
2. T-shirt Classic Logo — Noir
3. Polo Chad Prid — Vert Lime
4. T-shirt Camo Raglan — Blanc
5. T-shirt Classic Logo — Bleu Ciel
6. Polo Chad Prid — Blanc
7. T-shirt Sweet Mama — Blanc (Mockup)
8. Hoodie African Pride — Noir
9. T-shirt Don For Kwat — Noir
10. T-shirt Camo Raglan — Blanc (Mockup)

---

## 🔗 Contacts CHAD PRID

- **Tél / WhatsApp** : [0655258389](https://wa.me/212655258389)
- **TikTok** : [chad prid](https://vt.tiktok.com/ZSHEyvx36/)
- **Instagram** : [chad_prid](https://www.instagram.com/chad_prid)
- **Email** : chadprid@gmail.com

---

## 🔄 Réinitialiser la base de données

```bash
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan migrate:fresh --seed
```
