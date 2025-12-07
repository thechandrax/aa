#!/usr/bin/env zx

const frontendPath = "/var/www/quiz/client";

echo(chalk.blue("Front end project build"));

let admin_domain = await question("What is your admin domain name? (example: app.domain.com) ");
while (!admin_domain) admin_domain = await question("What is your admin domain name? (example: app.domain.com) ");
echo(chalk.green(`Your admin domain name is: ${admin_domain} \n`));

let domainName = await question("What is your domain name? (example: domain.com) ");
while (!domainName) domainName = await question("What is your domain name? (example: domain.com) ");
echo(chalk.green(`Your domain name is: ${domainName} \n`));

let tokenName = await question("Give your token name : (example: token) ");
while (!tokenName) tokenName = await question("Give your token name : (example: token) ");
echo(chalk.green(`Your token name is: ${tokenName}  \n`));

echo(chalk.blue("#Step 1 - Installing Frontend dependencies"));
await $`npm i --prefix ${frontendPath}`;

await $`rm -f ${frontendPath}/.env`;
await $`cp ${frontendPath}/.env.example ${frontendPath}/.env`;
await $`chmod 777 ${frontendPath}/.env`;
await $`sed -i "s|NEXT_PUBLIC_API_BASE_URL=.*|NEXT_PUBLIC_API_BASE_URL=https://${admin_domain}|" ${frontendPath}/.env`;
await $`sed -i "s|NEXT_PUBLIC_BASE_URL=.*|NEXT_PUBLIC_BASE_URL=https://${domainName}|" ${frontendPath}/.env`;
await $`sed -i "s|NEXT_PUBLIC_TOKEN_NAME=.*|NEXT_PUBLIC_TOKEN_NAME=${tokenName}|" ${frontendPath}/.env`;

echo(chalk.blue("#Step 3 - Build frontend"));
await $`npm run build --prefix ${frontendPath}`;
echo(chalk.green("✅ Build successful"));

cho(chalk.blue("#Step 4 - Start frontend with PM2"));
await $`pm2 start npm --name frontend -- run start --prefix ${frontendPath}`;
await $`pm2 save`;

echo(chalk.blue("Frontend setup success!"));
