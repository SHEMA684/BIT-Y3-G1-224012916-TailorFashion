# Test Plan — Online Women's Tailoring & Fashion (224012916)
Fill the **Actual** and **Result** columns while testing; add screenshots to `docs/screenshots/`.

| # | Type | Test case | Steps | Expected | Actual | Result |
|---|---|---|---|---|---|---|
| 1 | Happy | Register | Register with valid username/email/password | Redirect to login, "Account created" | | |
| 2 | Failure | Register duplicate | Register with existing username `admin` | "Username or email already taken" | | |
| 3 | Failure | Weak password | Register with 5-char password | Validation error, no account created | | |
| 4 | Happy | Login | Login as admin/password | Dashboard shown | | |
| 5 | Failure | Bad login | Wrong password | "Invalid credentials" | | |
| 6 | Failure | Unauthenticated | Open `index.php?r=orders/index` logged out | Redirect to login | | |
| 7 | Happy | Create order | Orders → New, fill valid data | Order appears in list, success message | | |
| 8 | Failure | Invalid order | Negative amount / empty garment | Error messages, nothing saved | | |
| 9 | Happy | Update order | Edit order status to `ready` | Status updated in list | | |
| 10 | Happy | Delete order | Admin deletes an order | Order removed | | |
| 11 | Failure | Delete in use | Delete a customer who has orders | "Cannot delete: record is used…" | | |
| 12 | Failure | Staff restrictions | Login as staff1; open `r=users/index` | 403 Admins only; no Delete buttons | | |
| 13 | Happy | Live search | Type "gown" in Orders search | Table filters via `api/orders` without reload | | |
| 14 | Failure | CSRF | Submit form with edited/removed `csrf` field | HTTP 419 error | | |
| 15 | Security | XSS | Create customer named `<script>alert(1)</script>` | Shown as plain text, no alert | | |
| 16 | Security | SQL injection | Search `' OR 1=1 --` | No error, no extra rows | | |
| 17 | Happy | Changelog | Sign in and select "What's new" in the header | Studio update page loads and latest update is shown | | |
| 18 | Failure | Changelog access | Open `index.php?r=changelog` while logged out | Redirect to login | | |
| 19 | Happy | Rate service | On the dashboard, select 4 stars | Four stars highlight and the page confirms the selection is not saved | | |
| 20 | Happy | Upload photo | Orders > Edit an order, choose a JPG under 2 MB, Save | Thumbnail shows in the Orders list. | | |
| 21 | Failure | Reject fake image | Upload a .txt file renamed to .jpg | Error "must be a JPG, PNG or WebP image", nothing saved. | | |
