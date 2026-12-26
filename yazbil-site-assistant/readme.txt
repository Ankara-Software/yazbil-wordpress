=== Yazbil Site Assistant ===
Contributors: yazbil
Tags: chatbot, ai, live chat, customer support, turkish
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An assistant that answers your visitors from the information you write. Works in Turkish and English.

== Description ==

You write what the assistant should know: opening hours, shipping, returns, prices. Visitors ask, the assistant answers from your text. When it does not know, it says so, and visitors can leave their name and phone number, which are sent to you by email.

This plugin adds the chat button to your site without editing your theme. When you save the code it also checks that the assistant exists and that your address is allowed.

**What it does not do:** it does not track orders, read live stock or book appointments, and it does not connect to WhatsApp or Instagram. Answers can be wrong; check important information.

= Türkçe =

Sitenize, yazdığınız bilgilere göre yanıt veren bir asistan ekler. Bilmediğinde bunu söyler; ziyaretçi adını ve telefonunu bırakırsa size e-posta gelir. Tema dosyasını düzenlemeniz gerekmez.

= A Yazbil account is required =

The assistant runs on yazbil.com. It is free for up to 100 replies a month. Current prices: [yazbil.com/fiyatlar](https://yazbil.com/fiyatlar)

== External services ==

This plugin connects to Yazbil (https://yazbil.com), the service that runs the assistant. Nothing is contacted until you paste a code and turn the assistant on.

* When you save the settings with the assistant turned on, your server requests the page of your assistant from yazbil.com to check the code. The request contains the assistant code and, as WordPress does by default, your site address in the user agent.
* On your public pages, visitors' browsers load `https://yazbil.com/widget/embed.js`. As with any request, their IP address and browser details reach yazbil.com.
* When a visitor opens the chat and writes, the messages are sent to Yazbil, which may pass them to a model reached through OpenRouter, Inc. in the United States ([terms](https://openrouter.ai/terms), [privacy](https://openrouter.ai/privacy)) or answer with a model on its own computer. Yazbil does not store the conversation on its servers.
* When a visitor leaves contact details, Yazbil emails them, together with the last question, to the owner of the assistant.

The chat window shows a small Yazbil link by default. You can hide it in your Yazbil account.

Service provider: [terms of use](https://yazbil.com/kullanim-sartlari), [privacy policy](https://yazbil.com/gizlilik).

== Installation ==

1. Install and activate the plugin.
2. Create an assistant at [yazbil.com](https://yazbil.com/#asistan). Enter your site address as the allowed site.
3. Copy the code Yazbil gives you.
4. Open Settings > Yazbil Assistant, paste the code, tick "Show the assistant on my site" and save.

== Frequently Asked Questions ==

= The button is there but the chat window stays empty =

Your address is probably missing from the allowed sites. `www.example.com` and `example.com` are different addresses. The settings page shows the exact address to add.

= Does it slow my site down? =

The script loads asynchronously. The chat window loads only when a visitor opens it.

= What happens when the monthly limit is reached? =

Visitors see the message you wrote for this case and can still leave their contact details if you allowed it.

== Changelog ==

= 1.0.1 =
* The description of external services names OpenRouter.

= 1.0.0 =
* First version.
