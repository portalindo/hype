up:
	docker-compose up
run:
	docker-compose up -d
	docker-compose exec php php artisan serve --host=0.0.0.0

bash:
	docker-compose exec php bash
down:
	docker-compose down

push:
	git status
	git add .
	git commit -m "update"
	git push origin dev/mhn