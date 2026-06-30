.PHONY: help run abort tailwind test stan
.DEFAULT_GOAL := help

## —— 🏆 CEB Tactical Operations ——————————————————————————————————————

help: ## 📋 Affiche les commandes disponibles
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-12s\033[0m %s\n", $$1, $$2}'

run: ## 🚀 Lance Docker et le serveur Symfony
	@echo "🐳 Démarrage de Docker..."
	docker compose up -d
	@echo "⏳ Attente que MySQL soit prêt..."
	@until docker compose exec database mysqladmin ping -h localhost --silent 2>/dev/null; do \
		sleep 1; \
	done
	@echo "✅ MySQL prêt !"
	@echo "🎮 Démarrage du serveur Symfony..."
	symfony serve -d
	@echo ""
	@echo "🏆 CEB Tactical Operations est lancé !"
	@echo "   ➜ Application : $$(symfony server:status --no-ansi 2>/dev/null | grep -oP 'https://127\.0\.0\.1:\d+' | head -1)"
	@echo "   ➜ PhpMyAdmin  : http://localhost:$$(docker compose port phpmyadmin 80 | cut -d: -f2)"
	@echo ""

tailwind: ## 🎨 Lance Tailwind en mode watch
	php bin/console tailwind:build --watch

test: ## 🧪 Lance les tests PHPUnit
	vendor/bin/phpunit

stan: ## 🔍 Lance PHPStan
	vendor/bin/phpstan analyse

abort: ## 🛑 Arrête Docker et le serveur Symfony
	@echo "🛑 Arrêt du serveur Symfony..."
	-symfony server:stop
	@echo "🐳 Arrêt de Docker..."
	docker compose down
	@echo ""
	@echo "💤 CEB Tactical Operations est arrêté. À bientôt Nolhan !"
	@echo ""
