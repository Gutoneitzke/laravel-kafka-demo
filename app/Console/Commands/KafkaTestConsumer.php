<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RdKafka\Conf;
use RdKafka\KafkaConsumer;

class KafkaTestConsumer extends Command
{
    protected $signature = 'app:kafka-consumer';
    protected $description = 'Consume messages from Kafka using rdkafka';

    public function handle()
    {
        $conf = new Conf();
        $conf->set('group.id', 'laravel-test-group-' . uniqid());
        $conf->set('metadata.broker.list', 'kafka:9092');
        $conf->set('enable.auto.commit', 'true');

        $consumer = new KafkaConsumer($conf);
        $consumer->subscribe(['test-topic']);

        $this->info("🟢 Listening for messages on topic: test-topic");

        while (true) {
            $message = $consumer->consume(10000); // timeout de 10s

            switch ($message->err) {
                case RD_KAFKA_RESP_ERR_NO_ERROR:
                    $this->info("📩 Received: " . $message->payload);
                    break;
                case RD_KAFKA_RESP_ERR__PARTITION_EOF:
                    $this->info("⏳ End of partition, waiting for more...");
                    break;
                case RD_KAFKA_RESP_ERR__TIMED_OUT:
                    $this->warn("⌛ Timeout waiting for messages...");
                    break;
                default:
                    $this->error("❌ Error: " . $message->errstr());
                    break;
            }
        }
    }
}
