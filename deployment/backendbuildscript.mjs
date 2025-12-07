#!/usr/bin/env zx

echo(chalk.blue("#Step 1 - Database creation and user creation. Make sure all the credentials are saved on your system."));

echo("Please enter the NAME of the new MySQL database! (example: quiz_db)");
let dbname = await question("database name: ");

echo("Please enter the MySQL database CHARACTER SET! (example: latin1, utf8, ...)");
echo("Enter utf8 if you don't know what you are doing");
let charset = await question("charset name: ");

echo("Creating new MySQL database...");
await $`sudo mysql -e "CREATE DATABASE ${dbname} /*\!40100 DEFAULT CHARACTER SET ${charset} */;"`;
echo("Database successfully created!");

echo("Showing existing databases...");
await $`sudo mysql -e "show databases;"`;

echo("\nPlease enter the NAME of the new MySQL database user! (example: rifa_user)");
let username = await question("database username: ");

echo("Please enter the PASSWORD for the new MySQL database user!");
let userpass = await question("database password: ");

echo("Creating new user...");
await $`sudo mysql -e "CREATE USER ${username}@'%' IDENTIFIED BY '${userpass}';"`;
echo("User successfully created!\n");

echo("Granting ALL privileges on ${dbname} to ${username}!");
await $`sudo mysql -e "GRANT ALL PRIVILEGES ON ${dbname}.* TO '${username}'@'%';"`;
await $`sudo mysql -e "FLUSH PRIVILEGES;"`;
echo(chalk.green("You're good now :)"));

echo(chalk.blue("#Step 1 - Installing Admin project"));
echo(chalk.blue("#Step 9: Setting Up Server & Project"));
let domainName = await question("What is your domain name? ");
echo(chalk.green(`Your domain name is http://${domainName} \n`));

echo("Giving permission for project");
await $`sudo chown -R www-data:www-data /var/www/quiz/admin/storage`;
await $`sudo chown -R www-data:www-data /var/www/quiz/admin/bootstrap/cache`;

echo(
    chalk.green(
        `Congratulations! your application running on YOUR_DOMAIN and serve it on you web browser and Install complete by using GUI. Your Database credentials \n Host: localhost, DB Name: ${dbname}, Username: ${username} Password: ${userpass} `,
    ),
);
