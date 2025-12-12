# Gerenciador de Projetos

Aplicação web single-page (SPA) para gerenciar projetos e suas respectivas tarefas, desenvolvida com Laravel (API RESTful) e React.js.

Este projeto permite gerenciar projetos e tarefas, com cálculo automático de progresso ponderado baseado na dificuldade das tarefas. O sistema utiliza um sistema de pontos de esforço onde:
- **Baixa**: 1 ponto
- **Média**: 4 pontos  
- **Alta**: 12 pontos

O progresso do projeto é calculado considerando o esforço total das tarefas concluídas em relação ao esforço total de todas as tarefas.

### Back-end
- **Laravel 12** - Framework PHP
- **MySQL 8.0** - Banco de dados
- **PHP 8.2** - Linguagem de programação

### Front-end
- **React 18** - Biblioteca JavaScript
- **Axios** - Cliente HTTP
- **CSS3** - Estilização

### Infraestrutura
- **Docker** - Containerização
- **Docker Compose** - Orquestração de containers

## Como Executar

### Pré-requisitos

- Docker e Docker Compose instalados
- Git (opcional, para clonar o repositório)

1. **Após clonar o repositório, duba os containers**:
   ```bash
   docker-compose up -d
   ```

2. **Execute as migrations** (dentro do container da API):
   ```bash
   docker-compose exec api php artisan migrate
   ```

3. **Acesse a aplicação**:
   - Frontend: http://localhost:3000
   - API: http://localhost:8000/api

## API Endpoints

### Projetos

- `GET /api/projects` - Lista todos os projetos com progresso
- `POST /api/projects` - Cria um novo projeto
  ```json
  {
    "name": "Nome do Projeto"
  }
  ```
- `GET /api/projects/{id}` - Retorna um projeto específico com progresso calculado

### Tarefas

- `POST /api/tasks` - Cria uma nova tarefa
  ```json
  {
    "title": "Título da Tarefa",
    "project_id": 1,
    "difficulty": "baixa|media|alta"
  }
  ```
- `PATCH /api/tasks/{id}/toggle` - Alterna o status de conclusão da tarefa
- `DELETE /api/tasks/{id}` - Exclui uma tarefa

## Testes

O projeto inclui testes unitários e de integração para a API, especialmente para a lógica de cálculo de progresso.

### Executar testes

```bash
docker-compose exec api php artisan test
```

### Executar testes específicos

```bash
# Testes de progresso
docker-compose exec api php artisan test --filter ProjectProgressTest

# Testes de projetos
docker-compose exec api php artisan test --filter ProjectTest

# Testes de tarefas
docker-compose exec api php artisan test --filter TaskTest
```

## Lógica de Cálculo de Progresso

O progresso é calculado usando um sistema de pontos de esforço:

1. Cada tarefa recebe pontos baseados na dificuldade:
   - Baixa: 1 ponto
   - Média: 4 pontos
   - Alta: 12 pontos

2. O progresso é calculado como:
   ```
   Progresso = (Esforço das tarefas concluídas / Esforço total) × 100
   ```

3. Exemplo:
   - 2 tarefas baixas concluídas (2 pontos)
   - 1 tarefa média concluída (4 pontos)
   - 1 tarefa alta não concluída (0 pontos)
   - Total: 6 pontos concluídos de 18 pontos totais
   - Progresso: (6/18) × 100 = 33.33%


### Acessar Banco De Dados

```bash

docker-compose exec mysql mysql -uroot -proot

```

### Exemplos de SELECT:

```sql
USE gerenciador_projetos;
SELECT * FROM projects;
SELECT * FROM tasks;
EXIT;
```
