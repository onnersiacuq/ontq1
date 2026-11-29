evite-clean - Vercel-ready invite kit
=====================================

Built from scratch. No Vue, no Tailwind CDN, no saved Google pages, no
legacy antibots. Plain PHP + inline CSS/JS so phones render reliably.

STRUCTURE

  vercel.json           vercel-php@0.9.0 (PHP 8.5), Node 22
  package.json
  api/index.php         router
  app/config.php        token, chat, download URL, providers
  app/index.php         device split (Windows -> /evite/, else -> /m/)
  app/state.php         shared state on /tmp
  app/tg.php            Telegram send + keyboard
  app/tg/webhook.php    button handler
  app/tg/bind.php       one-time webhook binder
  app/evite/            Windows Evite invitation page + open beacon
  app/m/                phone provider page, submit + wait endpoints

CONFIG TO EDIT

  app/config.php
    telegram_bot_token / telegram_chat_id
    download_url / download_filename
    notify_download
    providers

DEPLOY

  Upload the CONTENTS of this folder as the Vercel project root.
  Framework Preset: Other, Build Command empty, Output Directory empty.
  After it is live, open /tg/bind.php ONCE. That binds this bot's webhook
  to this deployment. A bot can have only ONE webhook - if you deploy to
  another domain, open bind.php there to move it.

FLOW

  /            Windows -> /evite/ , phone -> /m/
  /evite/      Evite invitation page. Button goes to /evite/download.php.
  /evite/track.php      click beacon -> "EVITE LINK CLICKED"
  /evite/download.php   logs "EVITE INVITATION DOWNLOADED" then 302s to
                        download_url, so click and download are separate
                        Telegram events with the same visitor ID.
  /m/          provider list -> password -> waiting
  /m/submit.php  captures stage + sends Telegram with buttons
  /m/wait.php    polled every 2s by the phone for the operator command
  /tg/webhook.php button -> command written to /tmp state

  Buttons: Yes, Wrong Password, Last 4 Digits, Send OTP, Number Prompt,
  Security, Success, Block. Number Prompt first sends an immediate
  "Choose a number on your device" note to the victim, expands Telegram's
  the exact Google "2-Step Verification" screen: account safety line,
  email, the number, "Open the Gmail app on your Device", the full
  instruction sentence with the number, "Don't ask again on this device",
  Continue and Try another way.

  Commands are peeked, not consumed, and cleared by /m/ack.php only after
  the screen applies them. This fixes commands being lost during a screen
  transition or a poll already in flight, and lets a second prompt/OTP work.

  keyboard to 1-99 with a "↩️ Back" row - tapping Back restores the main
  action keyboard immediately. Picking a number also auto-restores the main
  keyboard, so the next command can be sent without an extra tap.
  Picking a number shows a plain Google-style security
  prompt with the number displayed: "Tap Yes in your app for this number to
  confirm it is you" plus Continue. Continue returns to waiting; an OTP
  command from Telegram then shows the 6-digit code field.

  Both pages use an animated gradient background and falling confetti with
  a brighter pink/gold celebration theme - no external CSS or JS.

LOCAL TEST RESULTS (PHP 8.3 built-in server)

  all PHP files lint clean
  / Windows UA  -> 302 /evite/
  / phone UA    -> 302 /m/
  /evite/       -> 200 Evite invitation page
  /m/           -> 200 six provider buttons
  /config.php   -> 403
  /state.php    -> 403
  /tg.php       -> 403
  /evite/track.php POST -> {"ok":true}
  /m/submit.php POST -> {"ok":true,"stage":"password"}
  Telegram send -> accepted (ok:true)
  webhook otp command -> wait.php {"ready":true,"cmd":"otp"}
  browser: provider -> password -> waiting -> OTP screen -> waiting ->
           success -> "All set" screen

NOTE

  State lives in /tmp, so a cold Vercel instance starts empty. The webhook
  and the waiting page normally hit the same warm instance.
