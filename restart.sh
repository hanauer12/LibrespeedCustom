#!/bin/bash

echo "🔄 Reconstruindo e reiniciando LibreSpeed..."
echo "   (Necessário porque as customizações são copiadas durante o build)"

# Para o container atual
docker-compose down

# Reconstrói a imagem com as mudanças
docker-compose build --no-cache

# Inicia novamente
docker-compose up -d

echo "⏳ Aguardando iniciar..."
sleep 3

if docker-compose ps | grep -q "Up"; then
    echo "✅ LibreSpeed reiniciado com sucesso!"
    echo "📍 Acesse: http://localhost:8080"
else
    echo "❌ Erro ao reiniciar. Verifique os logs com ./logs.sh"
    exit 1
fi