# LCM Solutions DFW Shop: Testing Guide

This guide walks through testing the shop end to end: guest checkout, logged-in checkout, Stripe test payments, order emails and the admin screens.

> **Important:** Only test with Stripe **test mode** keys (`sk_test_...`). No real money moves in test mode. Never use a real card number.

---

## 1. Before you start

### 1.1 Server settings (Forge environment)

| Setting | Test value |
| --- | --- |
| `STRIPE_SECRET` | Your `sk_test_...` key |
| `STRIPE_WEBHOOK_SECRET` | The `whsec_...` of your **test-mode** webhook (optional, see 1.3) |
| `MAIL_*` | Working SMTP settings, or the Resend API mail setup |
| `MAIL_FROM_ADDRESS` | An address on your verified Resend domain (for example `noreply@resend.lcmsol.com`) |

After changing any setting, run `php artisan config:clear` on the server.

### 1.2 Admin setup

1. **Admin → Shipping:** add at least one active shipping method (carrier, timeframe, cost). With none, checkout charges no shipping.
2. **Admin → Store settings:**
   - Set **Send a copy of every order to** (comma-separated company addresses).
   - Set **Customer contact email** (used as the reply-to).
   - Turn on **Charge tax at checkout** and set the rate if you want to test tax.
   - Click **Save settings**.
3. **Admin → Products:** make sure at least one product is active and in stock.

### 1.3 Stripe webhook (optional for basic testing)

The return page marks an order paid on its own, so the webhook is not needed for a basic test. To test it too:

1. In Stripe, switch to **test mode**.
2. Go to **Developers → Webhooks → Add destination**.
3. Endpoint URL: `https://YOUR-DOMAIN/stripe/webhook`
4. Select these events:
   - `checkout.session.completed`
   - `checkout.session.async_payment_succeeded`
   - `checkout.session.async_payment_failed`
   - `checkout.session.expired`
5. Copy the **Signing secret** (`whsec_...`) into `STRIPE_WEBHOOK_SECRET`, then run `php artisan config:clear`.

Test mode and live mode have separate webhooks and separate secrets.

---

## 2. Use test email addresses (not your admin email)

**Do not use your admin login email as the customer email when testing guest checkout.**

Why this matters:

- The customer email is where the order confirmation goes. The company copy addresses (Store settings) are CC'd on it.
- If the customer address is also one of the copy addresses, it is left off the CC so nobody gets the email twice. You would see only one email and could not confirm that the CC works.
- Using a separate address also proves that a real customer, who is not an admin, receives their email.

### Use a separate Gmail address, or Gmail "plus" addresses

Any Gmail address you control works. With Gmail you can also add `+anything` to your address and the mail still arrives in the same inbox:

| Test address | Arrives in |
| --- | --- |
| `yourname+guest1@gmail.com` | `yourname@gmail.com` |
| `yourname+guest2@gmail.com` | `yourname@gmail.com` |
| `yourname+buyer@gmail.com` | `yourname@gmail.com` |

Use a different `+` address for each test so the orders are easy to tell apart. Keep these separate from your admin email and from the company copy addresses.

If an email does not arrive, check the Spam folder first.

---

## 3. Stripe test cards

Use these on the Stripe payment page. For every card:

- **Expiry:** any future date (for example `12/34`)
- **CVC:** any 3 digits (for example `123`)
- **ZIP / postal code:** any value (for example `75201`)
- **Name:** anything

| Scenario | Card number | Expected result |
| --- | --- | --- |
| Successful payment | `4242 4242 4242 4242` | Payment succeeds, order becomes **Paid** |
| Generic decline | `4000 0000 0000 0002` | Card is declined, order stays unpaid |
| Insufficient funds | `4000 0000 0000 9995` | Card is declined |
| Requires authentication (3-D Secure) | `4000 0025 0000 3155` | Stripe shows an authentication step. Choose **Complete** to succeed or **Fail** to fail |

More test cards are listed in Stripe's documentation under "Testing".

---

## 4. Test scenarios

### 4.1 Guest checkout (happy path)

1. Sign out (or use a private/incognito window).
2. Add a product to the cart and go to checkout.
3. Enter a **test Gmail address** (see section 2) and a shipping address.
4. Choose a shipping method from the dropdown and check that the total changes.
5. If tax is enabled, check the tax line.
6. Click pay. On the Stripe page, use card `4242 4242 4242 4242`.
7. You should land on the **order complete** page showing the items, shipping, tax and total.

**Verify:**

- [ ] The order complete page shows the correct breakdown.
- [ ] The test Gmail inbox received the confirmation email.
- [ ] The company copy addresses received a CC of the same email.
- [ ] In Admin → Orders, the order shows **Paid**, and "Confirmation emailed" has a time.
- [ ] The product stock went down by the quantity bought.
- [ ] The payment appears in the Stripe dashboard (test mode) under Payments.

### 4.2 Logged-in customer checkout

1. Register or log in as a normal customer (not an admin).
2. Repeat 4.1 and pay with `4242 4242 4242 4242`.
3. Check **Dashboard → My Orders** and **My Spending**.

### 4.3 Declined card

1. Start a checkout and pay with `4000 0000 0000 0002`.
2. Stripe shows an error and no payment is taken.

**Verify:**

- [ ] The order does not become **Paid**.
- [ ] No confirmation email is sent.

### 4.4 Abandoned or cancelled checkout

1. Start a checkout and click back or cancel on the Stripe page.

**Verify:**

- [ ] The order stays unpaid and no email is sent.

### 4.5 3-D Secure card

1. Pay with `4000 0025 0000 3155` and complete the authentication step.

**Verify:**

- [ ] The order becomes **Paid** and the email is sent.

### 4.6 Shipping and tax

1. In Admin → Shipping, add two methods with different costs.
2. At checkout, switch between them and check the total updates.
3. In Admin → Store settings, change the tax rate. Place a **new** order.

**Verify:**

- [ ] The new order uses the new rate.
- [ ] Older orders keep the amounts they were charged.

### 4.7 Resending an order email

1. In Admin → Orders, expand a paid order.
2. Click **Send again** (or **Send confirmation** if none was sent).

**Verify:**

- [ ] A success message appears and the email arrives again.

### 4.8 Webhook (only if set up in 1.3)

1. In Stripe, open your test webhook destination and use **Send test webhook**, or make a normal test purchase.
2. Check the webhook's event log in Stripe.

**Verify:**

- [ ] Stripe shows a `200` response for each event.
- [ ] A paid order is not emailed twice.

### 4.9 Volume pricing form

1. Open the Volume Pricing page, pick a label type from the dropdown and submit.

**Verify:**

- [ ] The request appears in Admin → Volume requests.
- [ ] The email arrives at `VOLUME_PRICING_TO` and `VOLUME_PRICING_CC`.

---

## 5. Troubleshooting

| Problem | What to check |
| --- | --- |
| Checkout button does nothing or errors | `STRIPE_SECRET` is set to a `sk_test_...` key, and you ran `php artisan config:clear` |
| Order stays unpaid after paying | Return to the order complete page, or check the webhook log in Stripe |
| No order email arrives | Look at the order in Admin → Orders. If it says "No confirmation email has been sent", the send failed. Check `storage/logs/laravel.log` |
| Log says "Connection timed out" to the mail host | The server cannot reach the SMTP port. Try another port or use the Resend API mail option |
| CC address gets nothing | The address is saved in Admin → Store settings, and you clicked **Save settings** |
| Email in the Spam folder | Check the sending domain is verified in Resend |
| Webhook returns 503 | `STRIPE_WEBHOOK_SECRET` is not set on the server |
| Webhook returns 400 | The signing secret does not match. Test-mode and live-mode secrets are different |
| Images are missing | Run `php artisan storage:link` once on the server |

---

## 6. Before going live

- [ ] Replace `STRIPE_SECRET` with the live key (`sk_live_...`).
- [ ] Create a **live-mode** webhook destination and set its `whsec_...` in `STRIPE_WEBHOOK_SECRET`.
- [ ] Run `php artisan config:clear`.
- [ ] Confirm the company copy addresses and tax settings with your accountant.
- [ ] Make one small real purchase and refund it in Stripe to confirm the full flow.
