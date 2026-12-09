<?php

/**
 * Shop pages. Plain copy a plating bench would actually publish.
 *
 * @return list<array<string, mixed>>
 */
return [
    [
        'title' => 'The bench',
        'slug' => 'about',
        'type' => 'page',
        'excerpt' => 'A plating bench in Sitapura. Gold plate and silver plate on brass.',
        'content' => <<<'HTML'
<p>Zari Studio is a plating bench in Sitapura, Jaipur. The pieces on this site are made and packed here. If a chain is on the site, it is on a tray in this workshop, not in a warehouse in another city.</p>
<p>The body of every piece is brass. Gold plate is 18k, about 2.5 micron, with a clear coat. Silver plate is rhodium finished, about 2 micron. Stones are crystal. A pearl strand is glass pearls, and the page says so. We do not sell solid gold, we do not sell sterling silver, and nothing is stamped 916 or 925.</p>
<h2>The counter</h2>
<p>Monday to Saturday, 10:30 to 6:30. Sunday the bench is closed. If you are in Jaipur and want to see a piece before you pay, call first. We put it on the tray. Screen colour is close, especially on gold plate, but a lamp in the workshop and a phone screen are not the same light.</p>
<h2>What we will not pretend</h2>
<ul>
<li>Plate wears. Perfume, sweat, and the shower take it off faster. The care page says how to slow that down. It does not stop it.</li>
<li>A micron thickness is a workshop measure, not a promise that the piece will look new after a year of daily wear.</li>
<li>We do not call crystal a diamond, and we do not call brass gold.</li>
</ul>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 0,
        'meta_title' => 'The bench | Zari Studio',
        'meta_description' => 'Zari Studio plates brass in Sitapura, Jaipur. 18k gold plate and rhodium silver plate. Not solid gold, not sterling.',
    ],
    [
        'title' => 'Plating & care',
        'slug' => 'care',
        'type' => 'page',
        'excerpt' => 'What the plate is, and how to keep it on the brass.',
        'content' => <<<'HTML'
<h2>What you are buying</h2>
<p>Brass first. Then plate. Gold plate is 18k gold, about 2.5 micron, sealed with a clear coat. Silver plate is rhodium over brass, about 2 micron. Rhodium is what keeps silver plate from going yellow in the first months. It is still plate.</p>
<p>Nothing in the shop is solid gold. Nothing is sterling. You will not find a 925 or 916 stamp, because those marks would be false.</p>
<h2>Stones and pearls</h2>
<p>Stones are crystal. Glass pearls are glass. The product page names what is on that piece. A halo, a tennis line, or a leaf of stones is crystal set in plate, which is why the price sits where it does.</p>
<h2>Keeping the plate</h2>
<ul>
<li>Perfume, lotion, and hairspray go on first. Jewellery goes on last, once they are dry.</li>
<li>Take it off for the shower, the pool, the gym, and sleep. Water and sweat sit under the plate and lift it.</li>
<li>Wipe with the untreated cloth in the pouch. Do not use silver dip, toothpaste, baking soda, or a cloth sold for solid gold. Those cut through plate.</li>
<li>Store each piece in its pouch. Chains in a pile scratch each other.</li>
<li>If the plate has already worn through to brass, a dip will not put it back. The bench can replate a piece. Write to us with a photo and the order number.</li>
</ul>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 1,
        'meta_title' => 'Plating and care | Zari Studio',
        'meta_description' => '18k gold plate at about 2.5 micron and rhodium silver plate at about 2 micron, on brass. How to wear it so the plate lasts.',
    ],
    [
        'title' => 'Shipping & returns',
        'slug' => 'shipping',
        'type' => 'page',
        'excerpt' => 'When a parcel leaves Jaipur, what it costs, and what can come back.',
        'content' => <<<'HTML'
<h2>When it leaves</h2>
<p>Most orders leave the Sitapura bench within two working days. An order placed on Sunday is packed on Monday. After it leaves Jaipur, the time depends on the pin code.</p>
<h2>What shipping costs</h2>
<ul>
<li>₹99 when the order is under ₹1,999.</li>
<li>Free once the order is ₹1,999 or more.</li>
<li>PLATE10 takes 10% off when the cart is over ₹1,499. One code on an order.</li>
</ul>
<p>We ship across India.</p>
<h2>Returns</h2>
<p>You have 7 days from delivery. The piece has to come back unworn, with the tag on, in the pouch it arrived in. Open the order in your account, or write with the order number, and we arrange the pickup.</p>
<p>Plate that has been worn cannot be resold, so we do not take worn pieces back. If that is a problem, see the piece in Jaipur before you buy, or order one finish and decide at the door before you wear it.</p>
<p>If it arrives damaged or it is the wrong piece, send a photo and the order number within two days of delivery. We replace it or refund it.</p>
<h2>How you can pay</h2>
<p>Cash on delivery, UPI, or bank transfer. You choose at checkout. The UPI id and the account are on that page.</p>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 2,
        'meta_title' => 'Shipping and returns | Zari Studio',
        'meta_description' => '₹99 shipping, free over ₹1,999. Parcels leave Jaipur in two working days. Unworn pieces can come back within 7 days.',
    ],
    [
        'title' => 'FAQs',
        'slug' => 'faqs',
        'type' => 'page',
        'excerpt' => 'Plate, hallmarks, delivery, and returns.',
        'content' => <<<'HTML'
<h2>The metal</h2>
<details>
<summary>Is this solid gold or sterling silver?</summary>
<p>No. Every piece is brass with a gold plate or a silver plate. Gold plate is 18k, about 2.5 micron. Silver plate is rhodium finished, about 2 micron.</p>
</details>
<details>
<summary>Will it be hallmarked or stamped 925?</summary>
<p>No. A hallmark or a 925 stamp on plated brass would be false, so we do not use them.</p>
</details>
<details>
<summary>Are the stones real diamonds?</summary>
<p>No. Stones are crystal. Pearls on the pearl strand are glass. The product page says what that piece is set with.</p>
</details>
<details>
<summary>How long does the plate last?</summary>
<p>With the care on the care page, everyday pieces usually keep their colour for months. Daily showers, perfume on the metal, and sleep will take it off sooner. We can replate a piece that has worn through. Write with a photo.</p>
</details>
<h2>Orders</h2>
<details>
<summary>Do you deliver outside Jaipur?</summary>
<p>Yes. Orders ship across India from the Sitapura bench.</p>
</details>
<details>
<summary>How much is delivery?</summary>
<p>₹99 under ₹1,999. Free once the order crosses that.</p>
</details>
<details>
<summary>Can I return it?</summary>
<p>Within 7 days, unworn, tag on. Worn plate does not come back.</p>
</details>
<details>
<summary>Can a shop order a run of one piece?</summary>
<p>Yes. Use the shops page. Tell us the piece, the finish, and how many. We price it before you pay.</p>
</details>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 3,
        'meta_title' => 'FAQs | Zari Studio',
        'meta_description' => 'Answers on gold plate, silver plate, hallmarks, shipping from Jaipur, and 7-day unworn returns.',
    ],
    [
        'title' => 'Support',
        'slug' => 'support',
        'type' => 'page',
        'excerpt' => 'An order, a finish, or a piece that arrived wrong.',
        'content' => <<<'HTML'
<p>Write to hello@zari.test or WhatsApp the bench number on the site. Put the order number in the first line if you have one.</p>
<h2>We can help with</h2>
<ul>
<li>Which finish is in the photo, and whether the other finish is the same piece.</li>
<li>Ring size. We use Indian sizes 12, 14, 16, and 18.</li>
<li>A parcel that is late, damaged, or the wrong piece.</li>
<li>A return that is still inside 7 days and has not been worn.</li>
<li>Replating a piece that has worn through to brass.</li>
</ul>
<p>The counter answers Monday to Saturday, 10:30 to 6:30. A message on Sunday is read on Monday morning.</p>
HTML,
        'is_published' => true,
        'show_in_footer' => true,
        'sort_order' => 4,
        'meta_title' => 'Support | Zari Studio',
        'meta_description' => 'Order help, ring sizes, returns, and replating for Zari Studio in Jaipur.',
    ],
];
