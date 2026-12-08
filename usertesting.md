# LCM Solutions DFW Shop: User Acceptance Testing

Thank you for helping test the shop. You do not need any technical knowledge. Just follow the steps and tick off what you see.

> **This is a test.** The shop is connected to Stripe's **test mode**. No real money will be charged, and you must **never type a real credit card number**. Use only the test cards below.

---

## What you need

- A web browser
- The shop's web address (ask the project owner)
- **Your own test email address.** Use a personal email such as Gmail that you can open. Do **not** use the email you use to log in as an administrator.
  - Tip for Gmail: you can add `+something` before the `@` and the mail still reaches you. For example, `yourname+test1@gmail.com` arrives in `yourname@gmail.com`. Use a different one for each test.
- A shipping address (any real-looking US address is fine, nothing will be shipped)

## Admin setup (do this first, before any testing)

An administrator must complete this section **once** before testers start. If it is skipped, guests will not be able to check out. Log in with the administrator account and use the **Admin** menu on the left.

### A. Add inventory so guests can check out

A product only appears in the shop, and can only be bought, if it is active and in stock.

1. Open **Admin → Products**.
2. Add a new product, or open an existing one to edit it. Enter at least a name, a price, and a **stock quantity** that is large enough for all the test orders (for example `100`).
3. Make sure the product is switched to **Active**.
4. Save.
5. Repeat so there are two or three products. This lets testers try different items and quantities.

- [ ] At least one active product has stock greater than zero
- [ ] The products show up in the shop when I am logged out

### B. Set up shipping methods

Guests choose from these in the dropdown at checkout. If none are active, checkout will charge **no shipping**.

1. Open **Admin → Shipping**.
2. Click to add a shipping method and fill in:
   - **Carrier** (for example `UPS Ground`)
   - **Timeframe** (for example `3-5 business days`)
   - **Cost** (for example `18.00`, or `0` for free shipping)
3. Save, and make sure the method is switched **on**.
4. Add at least two methods with different prices (for example a cheaper slower one and a more expensive faster one), so testers can see the total change.

- [ ] At least two shipping methods are listed and switched on
- [ ] The "No active shipping methods" warning is not showing

### C. Set up the store settings

1. Open **Admin → Store settings**.
2. **Store:**
   - **Store name:** the name shown in order emails.
   - **Customer contact email:** where customer replies go.
3. **Order notifications:** in **Send a copy of every order to**, enter the company email address or addresses that should receive a copy of every order. Separate several with commas. Use an address that is **not** the tester's own email, or you will not be able to tell whether the copy works.
4. **Tax:** to test tax, switch on **Charge tax at checkout** and enter the tax rate (for example `8.25`). Leave it off if you do not want tax in the tests. Check with your accountant for the correct rate before going live.
5. **Order confirmation email:** check the subject and the messages above and below the order. You can leave the defaults.
6. Click **Save settings** and wait for the "saved" message.

- [ ] Store name and contact email are filled in
- [ ] The company copy address is filled in
- [ ] Tax is set the way I want for the tests
- [ ] I clicked **Save settings** and saw the confirmation

### D. Check the Stripe test mode

- [ ] The Stripe dashboard shows **Test mode** switched on, so I can see the test payments there

---

## Test credit cards

On the payment page, use these. Fill in everything else with anything you like.

- **Expiry date:** any date in the future (for example `12/34`)
- **Security code (CVC):** any 3 numbers (for example `123`)
- **ZIP code:** any (for example `75201`)

| What you want to test | Card number |
| --- | --- |
| Payment works | `4242 4242 4242 4242` |
| Payment is declined | `4000 0000 0000 0002` |
| Extra security check | `4000 0025 0000 3155` |

---

## Test 1: Buy something as a guest (not logged in)

1. Open the shop in a private or incognito window so you are not logged in.
2. Browse the products and add one or more to your cart.
3. Go to the cart, then checkout.
4. Enter your test email address and a shipping address.
5. Choose a shipping option from the dropdown.
6. Look at the order summary. Check that the shipping and total look right.
7. Click to pay. On the payment page, use card `4242 4242 4242 4242`.
8. You should come back to the shop to an "order complete" page.

**Check these:**

- [ ] Products and quantities in the cart were correct
- [ ] The shipping dropdown showed the carrier, delivery time and price
- [ ] The total changed when I picked a different shipping option
- [ ] The payment page opened and accepted the card
- [ ] I came back to an order complete page with the right items and total
- [ ] I received a confirmation email at my test address within a few minutes
- [ ] The email had the correct items, shipping, tax and total
- [ ] The email had the correct shipping address

> If the email does not arrive, check your Spam or Junk folder, then tell the project owner.

---

## Test 2: Buy something with an account

1. Click **Register** and create an account with your test email address.
2. Log in, and add something to the cart.
3. Go through checkout and pay with `4242 4242 4242 4242`.
4. Open your **Dashboard**.

**Check these:**

- [ ] Registering and logging in worked
- [ ] My order appears under My Orders on the dashboard
- [ ] The amount spent matches what I paid
- [ ] I received a confirmation email

---

## Test 3: A declined card

1. Add something to the cart and go to checkout.
2. On the payment page, use card `4000 0000 0000 0002`.

**Check these:**

- [ ] The payment page showed a clear message that the card was declined
- [ ] I was **not** charged and did **not** get an order confirmation email

---

## Test 4: Changing your mind

1. Add something to the cart and go to checkout.
2. On the payment page, click the back arrow or cancel link.

**Check these:**

- [ ] I was returned to the shop without any error
- [ ] My cart still looked right
- [ ] I did **not** get an order confirmation email

---

## Test 5: Extra security check

1. Add something to the cart and go to checkout.
2. Pay with card `4000 0025 0000 3155`.
3. A pop-up will ask you to confirm. Click **Complete**.

**Check these:**

- [ ] The payment went through after I clicked Complete
- [ ] I received a confirmation email

---

## Test 6: The Volume Pricing form

1. Open the **Volume Pricing** page.
2. Choose a label type from the dropdown and fill out the form.
3. Submit it.

**Check these:**

- [ ] The label type dropdown listed the current products
- [ ] I saw a message that my request was sent
- [ ] If the form errors, I saw clear messages telling me what to fix (try leaving a required box empty)

---

## Test 7: Look and feel (optional)

Open the shop on your phone as well as your computer.

- [ ] Product pictures show fully and are not cut off
- [ ] Pages are easy to read and buttons are easy to tap
- [ ] The logo shows on the Login, Register and Reset password pages

---

## For the shop owner only

If you are testing as an administrator, also check these after placing a test order:

- [ ] **Orders** shows the order as **Paid** with the correct shipping and tax
- [ ] The company copy email address received a copy of the order email
- [ ] The **Send again** button on the order sends the email again
- [ ] The payment appears in your Stripe dashboard while it is in **test mode**

---

## Reporting a problem

For anything that did not work or looked wrong, please send:

1. **Which test** you were doing (for example "Test 1, step 7")
2. **What you expected** to happen
3. **What actually happened**
4. A **screenshot** if you can
5. The **date and time**, and the **email address** you used

## Test results

| Test | Passed? | Notes |
| --- | --- | --- |
| 1. Guest checkout | | |
| 2. Checkout with an account | | |
| 3. Declined card | | |
| 4. Changing your mind | | |
| 5. Extra security check | | |
| 6. Volume Pricing form | | |
| 7. Look and feel | | |

**Tester name:** ______________________  **Date:** ______________
