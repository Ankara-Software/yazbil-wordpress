Maintained by [Ankara Yazılım](https://github.com/Ankara-Software) | [Product page](https://yazbil.com/en/site-assistant) | [Türkçe](#türkçe)

# Yazbil Site Assistant for WordPress

Adds a chat assistant to a WordPress site. You write what it should know (opening hours, shipping, returns, prices) and it answers visitors from that text. When it does not know, it says so, and visitors can leave their name and phone number, which are emailed to you.

**What it does not do:** it does not track orders, read live stock or book appointments. Answers can be wrong; check important information.

## Install

1. Download `yazbil-site-assistant.zip` from the [latest release](https://github.com/Ankara-Software/yazbil-wordpress/releases/latest).
2. In WordPress open Plugins > Add New > Upload Plugin and choose the file.
3. Create an assistant at [yazbil.com/en/setup](https://yazbil.com/en/setup) and copy its code.
4. Open Settings > Yazbil Assistant, paste the code, tick "Show the assistant on my site" and save.

Requires WordPress 6.3 and PHP 7.4 or later. The plugin is not on WordPress.org yet.

## Account and price

The assistant runs on yazbil.com and needs an account. It is free for up to 100 replies a month. Current prices: [yazbil.com/en/website-ai-chatbot-pricing](https://yazbil.com/en/website-ai-chatbot-pricing).

## What leaves your site

- Nothing is contacted until you paste a code and turn the assistant on.
- When you save the settings, your server asks yazbil.com whether the assistant exists.
- On public pages, visitors' browsers load `https://yazbil.com/widget/embed.js`.
- Messages written in the chat go to Yazbil, which may pass them to a model reached through OpenRouter, Inc. in the United States or answer with a model on its own computer. Conversations are not stored on Yazbil servers.
- Contact details a visitor leaves are emailed, with the last question, to the owner of the assistant.

The full text is in [`readme.txt`](yazbil-site-assistant/readme.txt).

## Without WordPress

Any site that accepts a script tag can use the same assistant. The setup page gives you the line to paste.

## Türkçe

WordPress sitenize, yazdığınız bilgilere göre yanıt veren bir asistan ekler. Bilmediğinde bunu söyler; ziyaretçi adını ve telefonunu bırakırsa size e-posta gelir. Tema dosyasını düzenlemeniz gerekmez.

1. [Son sürümden](https://github.com/Ankara-Software/yazbil-wordpress/releases/latest) `yazbil-site-assistant.zip` dosyasını indirin.
2. WordPress'te Eklentiler > Yeni Ekle > Eklenti Yükle ile yükleyin.
3. Asistanınızı [yazbil.com/kur](https://yazbil.com/kur) sayfasında oluşturup kodunu alın.
4. Ayarlar > Yazbil Asistanı sayfasına kodu yapıştırıp kaydedin.

Anlatım: [WordPress siteye yapay zekâ asistanı ekleme](https://yazbil.com/wordpress-yapay-zeka-asistani)

## Support

destek@yazbil.com, in Turkish or English. License: GPL-2.0-or-later.
