<?php

/**
 * Shop pages. Plain operational copy, stored as HTML the storefront already allows.
 *
 * @return list<array<string, mixed>>
 */
return [
    [
        'title' => 'About',
        'slug' => 'about',
        'type' => 'page',
        'excerpt' => 'The Lodhi Road shop, and what is on the shelves.',
        'content' => <<<'HTML'
<p>Neev is the home shop at 14 Lodhi Road. Bedsheets, table linen, lamps, rugs, kitchen pieces, bath, a short garden shelf, and a few gifts. If it is on the site, it is packed from this shop.</p>
<p>The floor is open Tuesday to Sunday, 11:00 to 7:30. Monday the shop is closed. An order placed on Monday is packed on Tuesday morning.</p>
<h2>On the shelves</h2>
<ul>
<li>Bedsheets and covers. Sizes are listed on the product page. Queen and single are different prices, so pick the size before you pay.</li>
<li>Table linen, lamps, rugs, and dhurries.</li>
<li>Kitchen and dining pieces meant to be used, not only displayed.</li>
<li>Bath towels, planters, and a small gift shelf. Bath mats, candles, and artificial plants are final sale. The product page says so before checkout.</li>
</ul>
<h2>If you want to see it first</h2>
<p>Call the shop and ask them to hold it. If it is in stock, they keep it at the counter the same day. Screen colours are close, not exact, especially on the sage and sand linens.</p>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 0,
        'meta_title' => 'About Neev',
        'meta_description' => 'Neev is a home shop at 14 Lodhi Road, New Delhi. Bedsheets, linen, rugs, kitchen, and bath, packed from the shop.',
    ],
    [
        'title' => 'Shipping & returns',
        'slug' => 'shipping',
        'type' => 'page',
        'excerpt' => 'Dispatch times, the delivery charge, and what can come back.',
        'content' => <<<'HTML'
<h2>When it leaves</h2>
<p>Most orders leave the shop within 48 hours. Furniture, including the oak chair, is packed on its own and takes about five days. If a piece is made to order, the product page says so.</p>
<h2>What shipping costs</h2>
<ul>
<li>₹99 when the order is under ₹2,499.</li>
<li>Free once the order is ₹2,499 or more.</li>
<li>HOUSE15 takes 15% off when the cart is over ₹1,999. One code on an order.</li>
</ul>
<p>We ship across India. After the parcel leaves Delhi, the time depends on the pin code. Delhi is usually quicker than a far state.</p>
<h2>Returns</h2>
<p>If the product page says returnable, you have 30 days. Send it back unused, unwashed, and in the pack it arrived in. Open the order in your account, or write to us with the order number, and we arrange the pickup.</p>
<p>Bath mats, gift candles, and artificial plants are final sale. That is marked on the product page before you pay.</p>
<p>If it arrives damaged or it is the wrong item, send a photo and the order number within two days of delivery. We replace that item or refund it.</p>
<h2>How you can pay</h2>
<p>Cash on delivery, UPI, or bank transfer. You choose at checkout. The UPI id and the account details are on that page.</p>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 1,
        'meta_title' => 'Shipping & returns | Neev',
        'meta_description' => '₹99 shipping, free over ₹2,499. Most orders leave in 48 hours. Returnable pieces come back within 30 days.',
    ],
    [
        'title' => 'FAQs',
        'slug' => 'faqs',
        'type' => 'page',
        'excerpt' => 'Delivery, returns, HOUSE15, and the shop.',
        'content' => <<<'HTML'
<h2>Shipping</h2>
<details>
<summary>Do you deliver outside Delhi?</summary>
<p>Yes. Orders ship across India from the Lodhi Road shop.</p>
</details>
<details>
<summary>How much is delivery?</summary>
<p>₹99 on orders under ₹2,499. Free once the order crosses that.</p>
</details>
<details>
<summary>When will it ship?</summary>
<p>Most orders leave within 48 hours. A large piece, such as the oak chair, takes about five days.</p>
</details>
<h2>Returns and payment</h2>
<details>
<summary>Can I return it?</summary>
<p>Returnable pieces can come back within 30 days if they are unused and still packed. Bath mats, candles, and artificial plants are final sale. The product page says which applies.</p>
</details>
<details>
<summary>What if it arrives damaged?</summary>
<p>Send a photo and the order number within two days of delivery. We replace that item or refund it.</p>
</details>
<details>
<summary>Which payments do you take?</summary>
<p>Cash on delivery, UPI, and bank transfer. You pick one at checkout.</p>
</details>
<details>
<summary>What does HOUSE15 do?</summary>
<p>15% off when the order is over ₹1,999. Enter it in the bag. One code on an order.</p>
</details>
<h2>The shop</h2>
<details>
<summary>Can I see a bedsheet before I buy?</summary>
<p>Yes. Call the shop and ask them to hold it. The address, number, and hours are on the Support page. The floor is open Tuesday to Sunday, 11:00 to 7:30.</p>
</details>
<details>
<summary>Do you gift wrap?</summary>
<p>Yes. Write it in the note at checkout, and say if a card should go in the box.</p>
</details>
<details>
<summary>I need more than a few pieces.</summary>
<p>Weddings, offices, and housewarmings go through the bulk form. Tell us the piece, how many, and the date you need them.</p>
</details>
<details>
<summary>How do I ask about an order I already placed?</summary>
<p>Sign in and open the order. Then use the contact form and put the order number in the subject.</p>
</details>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 2,
        'meta_title' => 'FAQs | Neev',
        'meta_description' => 'Delivery charges, returns, HOUSE15, gift wrap, and how to ask about an order.',
    ],
    [
        'title' => 'Support',
        'slug' => 'support',
        'type' => 'page',
        'excerpt' => 'Orders, returns, and how to reach the shop.',
        'content' => <<<'HTML'
<p>If the order is already placed, sign in and open it. You will see the address, the amount, and what you bought. If something is wrong, write to the shop with that order number.</p>
<h2>Where to go</h2>
<ul>
<li><a href="/account/orders">Your orders</a>, once you are signed in.</li>
<li><a href="/page/shipping">Shipping cost, dispatch time, and returns</a>.</li>
<li><a href="/page/faqs">Short answers</a> on delivery, HOUSE15, and gift wrap.</li>
<li><a href="/contact">Write to the shop</a> when none of that covers it.</li>
<li><a href="/bulk-orders">A wedding, an office, or a large quantity</a>.</li>
</ul>
<h2>Shop hours</h2>
<p>The floor is open Tuesday to Sunday, 11:00 to 7:30. Monday the shop is closed. A message sent on Monday is read on Tuesday morning.</p>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 3,
        'meta_title' => 'Support | Neev',
        'meta_description' => 'Help with an order, a return, or a product. Call the Lodhi Road shop or write to us.',
    ],
];
