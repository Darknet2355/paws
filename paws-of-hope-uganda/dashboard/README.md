# Paws of Hope Uganda — Image Dashboard

This is a simple, password-protected control panel that lets the site owner
upload and swap out photos on the live website without touching any code.

## What's included

```
dashboard/
  login.php       ← sign-in page
  index.php       ← the main dashboard (upload/remove photos)
  actions.php     ← handles the upload/delete requests (no direct use)
  auth.php        ← login/session/CSRF logic (no direct use)
  helpers.php     ← file-handling logic (no direct use)
  config.php      ← YOUR LOGIN AND SETTINGS LIVE HERE
  logout.php      ← signs you out
  images.json     ← records which uploaded file belongs to which photo slot
  uploads/        ← uploaded photos are stored here
```

The main website (`index.html`) automatically checks `dashboard/images.json`
when it loads and swaps in any custom photos you've uploaded. If you haven't
uploaded anything yet, the site just shows its normal default photos — nothing
breaks.

## 1. Set your own login

Open `config.php` and change these two lines:

```php
define('DASHBOARD_USERNAME', 'admin');
define('DASHBOARD_PASSWORD_HASH', '...');
```

The default login is:
- **Username:** `admin`
- **Password:** `PawsOfHope2026`

**Change the password before putting this online.** To generate a new password
hash, run this command on any computer with PHP installed (or ask your
developer/host to run it for you):

```
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
```

Copy the long string it prints out and paste it in as the value of
`DASHBOARD_PASSWORD_HASH` in `config.php`.

## 2. Upload the files to your web host

Upload the whole project — the `index.html` file, and the `dashboard` folder
next to it — to your web hosting account, keeping the same folder structure.
Your host must support PHP (most standard web hosting does).

Make sure the `dashboard/uploads` folder is writable by the web server. If
photos fail to upload once it's live, ask your host to set that folder's
permissions to `755` or `775`.

## 3. Using the dashboard

1. Go to `yourdomain.com/dashboard/login.php` and sign in.
2. You'll see a card for each photo spot on the website (the hero banner,
   the About section photo, gallery photos, etc.), each with:
   - A preview of the current photo
   - An upload button to replace it
   - A "Remove" link to delete it and go back to the default
3. Pick an image (JPG, PNG, or WEBP, up to 5MB) and click **Upload**. The new
   photo appears on the live site immediately — no need to touch any code.
4. Click **View Site** in the top bar at any time to see your changes.

## Security notes

- The dashboard is protected by a login screen and session cookies.
- Every upload is checked to confirm it's a real image file (not just by its
  file name), and files are renamed automatically so they can't overwrite
  anything unexpected or be used to run code on your server.
- Still, it's good practice not to link to `/dashboard` from anywhere on your
  public site, and to keep your password private.
- If you ever suspect someone else has your password, change it right away
  using the steps in section 1.

## Troubleshooting

- **"Could not save the file on the server"** — the `dashboard/uploads`
  folder isn't writable. Ask your host to fix its permissions.
- **Forgot your password** — open `config.php` on the server and set a new
  `DASHBOARD_PASSWORD_HASH` using the command in section 1.
- **Uploaded photo doesn't show up on the site** — try a hard refresh
  (Ctrl/Cmd + Shift + R) since browsers sometimes cache the old photo.
