#!/bin/bash

echo "🚀 Iniciando LibreSpeed customizado..."

# Verifica se Docker está rodando
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker não está rodando. Por favor, inicie o Docker primeiro."
    exit 1
fi

# Verifica se precisa fazer build
if ! docker images | grep -q "libresppedcustom-librespeed"; then
    echo "📦 Construindo imagem pela primeira vez..."
    docker-compose build
fi

# Inicia os containers
docker-compose up -d

# Aguarda containers iniciarem
echo "⏳ Aguardando containers iniciarem..."
sleep 5

# Verifica status
if docker-compose ps | grep -q "Up"; then
    echo "✅ LibreSpeed iniciado com sucesso!"
    echo ""
    echo "📍 Acesse: http://localhost:8080"
    echo ""
    echo "📋 Comandos úteis:"
    echo "   ./stop.sh          - Parar o servidor"
    echo "   ./restart.sh       - Reconstruir e reiniciar (use após editar arquivos)"
    echo "   ./logs.sh          - Ver logs em tempo real"
    echo ""
else
    echo "❌ Erro ao iniciar. Verifique os logs:"
    docker-compose logs
    exit 1
fi