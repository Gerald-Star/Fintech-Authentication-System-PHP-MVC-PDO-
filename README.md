PHP MVC login/register system with:

✅ Bootstrap modal for Login & Register

✅ Background image on body (fintech-themed, repeating to fill screen)

✅ PDO (secure MySQL access)

✅ Strong server-side validation

✅ Google & Facebook social login buttons (OAuth-ready placeholders)

✅ Clean MVC folder structure

✅ Production-style code (portfolio-ready)








# STRUCTURE OF MVC AND LOGIN/REGISTER

## Rule You Must Remember

Control should come from -> public/index.php

✔ index.php controls structure
✔ views only display content
❌ views should not include other views randomly


## Let index.php Handle Layout

Your public/index.php should be:
<?php
session_start();

require_once __DIR__ . '/../app/views/layout/header.php';
require_once __DIR__ . '/../app/views/home/home.php';
require_once __DIR__ . '/../app/views/auth/auth_modal.php';
require_once __DIR__ . '/../app/views/layout/footer.php';


## Why require_once?

include → shows warning but continues

require → stops script if file not found

require_once → safest for components


## Important MVC Rule Structure
- header.php (Navbar + Bootstrap + CSS)
- 


## Since public is your web root:

All assets must be referenced relative to public, not project root.

Correct:

css/style.css
js/script.js
images/bg.jpg

Wrong:

/public/css/style.css
../public/css/style.css



## How To Confirm CSS Is Loading

Open browser → Right click → Inspect → Network → Reload page.

If style.css shows 404 ❌ → path still wrong
If it shows 200 ✅ → working



## Bad MVC Practice

👉 Views should NOT load other views using relative paths like this.
You should NOT include views inside other views in MVC.


## Never Use This in Root index.php
dirname(__DIR__)

That is only used when:

Your file is inside a subfolder

Because:

__DIR__ inside index.php = fintech_auth

dirname(__DIR__) = PHP_MVC_Login_Register

So you're going one level too far up.


### Always avoid:
../../../file.php
Always prefer:
__DIR__
dirname(__DIR__)
define('BASE_PATH', ...)

That’s how professional backend systems (like Laravel) handle paths.


## Password stronger validation:

if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,}$/", $password)) {
    $errors[] = "Password must contain at least 8 characters, including uppercase, lowercase, and a number.";
}

That gives:

✔ Minimum 8 characters
✔ At least 1 uppercase
✔ At least 1 lowercase
✔ At least 1 number

Very fintech-grade 🔐