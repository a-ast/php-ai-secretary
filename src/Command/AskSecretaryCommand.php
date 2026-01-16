<?php

namespace App\Command;

use App\Application\TaskAgent;
use App\Domain\QueryTasks;
use NeuronAI\Chat\Messages\UserMessage;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'secretary:ask',
    description: 'Ask the secretary a question.'
)]
final class AskSecretaryCommand extends Command
{
    public function __construct(
        private readonly TaskAgent $taskAgent,
        private readonly QueryTasks $queryTasks,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('question', InputArgument::REQUIRED, 'Question to ask the secretary');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $question = (string) $input->getArgument('question');

        $response = $this->taskAgent->chat(new UserMessage($question));
        //$tasks = $this->queryTasks->getTasks();

        /** @var Notion\Pages\Page $task */
        // foreach ($tasks as $task) {
        //     var_dump($task->toArray());
        // }

        $io->writeln($response->getContent());

        return Command::SUCCESS;
    }
}
