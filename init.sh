#!/bin/bash

if [ ! -f api/.env ]; then
    cp api/.env.example api/.env 2>/dev/null || echo "Arquivo .env.example não encontrado"
fi

docker-compose exec -T api php artisan key:generate 2>/dev/null || echo "Container não está rodando. Execute: docker-compose up -d"

docker-compose exec -T api php artisan migrate --force 2>/dev/null || echo "Container não está rodando. Execute: docker-compose up -d"

echo "Frontend: http://localhost:3000"
echo "API: http://localhost:8000/api"