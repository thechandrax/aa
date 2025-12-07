/** @format */

echo(chalk.green("🚀 Started Setup server"));

echo(chalk.blue("Give permissions to admin and client directory"));
await $`sudo chown -R www-data:www-data /var/www/quiz/admin`;
await $`sudo chown -R www-data:www-data /var/www/quiz/client`;
await $`sudo chmod -R 755 /var/www/quiz/admin`;
await $`sudo chmod -R 755 /var/www/quiz/client`;

/* -----------------------------
   Step 0 - Update & Clean Apache
----------------------------- */
echo(chalk.blue("#Step 0 - Updating the system"));
await $`sudo apt-get update && sudo apt-get upgrade -y`;

echo(chalk.blue("#Step 0 - uninstalling apache2 if installed"));
await $`sudo apt-get remove -y apache2 || true`;

/* -----------------------------
   Step 1 - Install Nginx
----------------------------- */
echo(chalk.blue("#Step 1 - Installing Nginx"));
await $`sudo apt-get install -y software-properties-common`;
await $`sudo add-apt-repository -y ppa:ondrej/php`;
await $`sudo apt-get update`;
await $`sudo apt-get install -y nginx`;

/* -----------------------------
   Step 2 - Configure Firewall
----------------------------- */
echo(chalk.blue("#Step 2: Adjusting the Firewall"));
await $`sudo ufw allow OpenSSH`;
await $`sudo ufw allow 'Nginx Full'`;
await $`sudo ufw default deny incoming`;
await $`sudo ufw default allow outgoing`;
await $`sudo ufw --force enable`;
await $`sudo ufw status verbose`;

/* -----------------------------
   Step 3 - Check Nginx
----------------------------- */
echo(chalk.blue("#Step 3 – Checking your Web Server"));
await $`sudo systemctl enable nginx`;
await $`sudo systemctl start nginx`;
await $`sudo systemctl status nginx --no-pager | head -n 10`;

/* -----------------------------
   Step 4 - PHP & Composer
----------------------------- */
echo(chalk.blue("#Step 4 - Install PHP 8.3 & Extensions"));
await $`sudo apt-get install -y php8.3-fpm php8.3-mysql php8.3-cli php8.3-common php8.3-curl php8.3-fileinfo php8.3-gd php8.3-bcmath php8.3-gettext php8.3-mbstring php8.3-exif php8.3-mysqli php8.3-pdo php8.3-zip unzip`;

echo(chalk.blue("#Step 4.1 - Install Composer"));
await $`php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"`;
await $`php -r "if (hash_file('sha384', 'composer-setup.php') === 'dac665fdc30fdd8ec78b38b9800061b4150413ff2e3b6f88543c636f7cd84f6db9189d43a81e5503cda447da73c7e5b6') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"`;
await $`php composer-setup.php`;
await $`php -r "unlink('composer-setup.php');"`;
await $`sudo mv composer.phar /usr/local/bin/composer`;
await $`sudo apt install php8.3-fpm -y`;

/* -----------------------------
   Step 5 - MySQL
----------------------------- */
echo(chalk.blue("#Step 5 - Install MySQL"));
await $`sudo apt-get install -y mysql-server`;
await $`sudo systemctl enable mysql`;
await $`sudo systemctl start mysql`;

/* -----------------------------
   Step 9 - Setup Admin & Client Nginx Config
----------------------------- */
echo(chalk.blue("#Step 9: Setting Up Server & Project"));
let adminDomain = await question("What is your admin domain name? (example: app.domain.com) ");
while (!adminDomain) adminDomain = await question("What is your admin domain name? (example: app.domain.com) ");
let clientDomain = await question("What is your client domain name? (example: domain.com) ");
while (!clientDomain) clientDomain = await question("What is your client domain name? (example: domain.com) ");

echo(chalk.blue("Configuring Nginx for Admin Panel..."));
await $`sudo echo '
server {
    listen 80;
    server_name ${adminDomain} www.${adminDomain};

    root /var/www/quiz/admin/public;
    index index.php index.html;
    charset utf-8;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
    }

    error_page 404 /index.php;

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
' > '/etc/nginx/sites-available/${adminDomain}.conf'`;

echo(chalk.blue("Configuring Nginx for Client Panel..."));
await $`sudo echo '
server {
    listen 80;
    server_name ${clientDomain} www.${clientDomain};

    root /var/www/quiz/client;

    location /_next/static/ {
        alias /var/www/quiz/client/.next/static/;
        add_header Cache-Control "public, max-age=31536000, immutable";
    }

    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
' > '/etc/nginx/sites-available/${clientDomain}.conf'`;

await $`sudo ln -sf /etc/nginx/sites-available/${adminDomain}.conf /etc/nginx/sites-enabled/${adminDomain}.conf`;
await $`sudo ln -sf /etc/nginx/sites-available/${clientDomain}.conf /etc/nginx/sites-enabled/${clientDomain}.conf`;

echo(chalk.blue("Testing and restarting Nginx..."));
await $`sudo nginx -t`;
await $`sudo systemctl restart nginx`;

/* -----------------------------
   Step 10 - Let's Encrypt
----------------------------- */
echo(chalk.blue("#Enter your email address to set up Let's Encrypt SSL"));
let email = await question("What is your email address?");
while (!email) email = await question("What is your email address?");

echo(chalk.blue("Securing Nginx with Let's Encrypt SSL"));
await $`sudo apt-get install -y certbot python3-certbot-nginx`;
await $`sudo certbot --nginx \
  -d ${clientDomain} -d www.${clientDomain} \
  --non-interactive \
  --agree-tos \
  --redirect \
  --email ${email}`;
await $`sudo certbot --nginx \
  -d ${adminDomain} -d www.${adminDomain} \
  --non-interactive \
  --agree-tos \
  --redirect \
  --email ${email}`;

/* -----------------------------
   Step 11 - Restart Nginx
----------------------------- */
echo(chalk.blue("Restarting Nginx..."));
await $`sudo systemctl restart php8.3-fpm`;
await $`sudo systemctl reload nginx`;

echo(chalk.green("✅ Nginx + PHP + MySQL + SSL setup completed successfully!"));
