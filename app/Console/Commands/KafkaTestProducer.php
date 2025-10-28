<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RdKafka\Conf;
use RdKafka\Producer;

class KafkaTestProducer extends Command
{
    protected $signature = 'app:kafka-producer';
    protected $description = 'Send a message to Kafka using rdkafka';

    public function handle()
    {
        // Configuração do Kafka
        $conf = new Conf();
        $conf->set('bootstrap.servers', 'kafka:9092');

        // Cria produtor
        $producer = new Producer($conf);
        $topic = $producer->newTopic('test-topic');

        // Mensagem dinâmica com timestamp
        $message = 'Mensagem de teste enviada em ' . now();

        $this->info("Sending: {$message}");

        $topic->produce(RD_KAFKA_PARTITION_UA, 0, $message);

        // Aguarda flush (até 5 tentativas de 1s)
        for ($flushRetries = 0; $flushRetries < 5; $flushRetries++) {
            $result = $producer->flush(1000);
            if ($result === RD_KAFKA_RESP_ERR_NO_ERROR) {
                $this->info('✅ Message sent successfully to Kafka!');
                return;
            }
        }

        $this->error('❌ Failed to flush messages after 5 attempts.');
    }
}
