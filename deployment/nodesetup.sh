#!/bin/bash
set -e

echo "🔄 Updating package list..."
sudo apt-get update -y

echo "📦 Installing Node.js 22.x ..."
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt-get install -y nodejs build-essential

echo "🚀 Installing PM2 (process manager)..."
sudo npm install -g pm2

echo "🛠 Installing zx (script runner)..."
sudo npm install -g zx

echo "✅ Installation complete!"

# Show installed versions for confirmation
echo "Node.js version: $(node -v)"
echo "NPM version: $(npm -v)"
echo "PM2 version: $(pm2 -v)"
echo "ZX version: $(zx -v)"

echo "⚡ Setting up PM2 startup (systemd)..."
sudo pm2 startup systemd -u $USER --hp $HOME

echo "✅ PM2 startup configured!"