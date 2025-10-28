# Laravel + Kafka Example

This project demonstrates how to integrate **Apache Kafka** with a **Laravel application** using Docker.  
It provides a ready-to-run setup for producing and consuming Kafka messages directly from Laravel artisan commands.

---

## 🚀 Features

- Laravel 11 (PHP 8.2)  
- Kafka + Zookeeper (Confluent images)  
- MySQL 8.0  
- PHP extension: `rdkafka` (via PECL)  
- Simple **producer** and **consumer** artisan commands  

---

## 🧰 Requirements

Make sure you have the following installed on your machine:

- [Docker](https://www.docker.com/)  
- [Docker Compose](https://docs.docker.com/compose/)  
- [Git](https://git-scm.com/)  
- [Composer](https://getcomposer.org/)  

---

## 🐳 Docker Setup

### 1. Build and start containers

```bash
docker compose up -d --build
```

This will start:

- PHP + Laravel container (`laravel_app`)  
- MySQL (`mysql_db`)  
- Zookeeper  
- Kafka  

### 2. Access the Laravel container

```bash
docker exec -it laravel_app bash
```

### 3. Install Laravel dependencies (inside container)

```bash
composer install  
cp .env.example .env  
php artisan key:generate  
php artisan migrate
```

---

## 🧩 Kafka Integration

The Docker setup includes:

- **Zookeeper** at `zookeeper:2181`  
- **Kafka broker** at `kafka:9092`  

### Producer Command

Send a message to Kafka:

```bash
php artisan app:kafka-producer
```

This command publishes a message to the topic `test-topic`.

### Consumer Command

Start listening to messages from Kafka:

```bash
php artisan app:kafka-consumer
```

When you run the producer, you should see the consumer print:

Received: Hello Kafka from Laravel!

---

## ⚙️ Configuration

| Setting | Description | Default |
|----------|--------------|----------|
| `metadata.broker.list` | Kafka broker address | `kafka:9092` |
| `group.id` | Consumer group ID | `laravel-test-group-{random}` |
| `enable.auto.commit` | Auto mark messages as processed | `true` |

> 🧠 You can customize these options directly inside the producer or consumer command classes.

---

## 🧠 Useful Commands

Rebuild containers:  
```bash
docker compose up -d --build  
```

View logs:  
```bash
docker compose logs -f kafka  
```

Access MySQL:  
```bash
docker exec -it mysql_db mysql -ularavel -psecret  
```

Stop and remove containers:  
```bash
docker compose down  
```

---

## 🧾 Notes

- Inside Docker, the hostname for Kafka is **`kafka`**, not `localhost`.  
- If you restart or rebuild containers, Kafka data will reset unless you mount a volume.  
- The PHP `rdkafka` extension is preinstalled via the Dockerfile.  

---

## 🧑‍💻 Author

**Gustavo Neitzke**  
YouTube: [@gustavoneitzke](https://www.youtube.com/@gustavoneitzke)  
Tech content and tutorials on Laravel, Vue, and DevOps 🚀
