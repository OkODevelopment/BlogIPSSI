<?php

namespace App\Command;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:promote-user',
    description: 'Promote a user to ROLE_ADMIN by email',
)]
class PromoteUserCommand extends Command
{
    public function __construct(private UserRepository $userRepository, private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'User email');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = (string) $input->getArgument('email');
        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            $output->writeln('<error>User not found.</error>');
            return Command::FAILURE;
        }

        $user->setRoles(['ROLE_ADMIN']);
        $user->setIsActive(true);
        $user->setUpdatedAt(new \DateTimeImmutable());
        $this->entityManager->flush();

        $output->writeln('<info>User promoted to ROLE_ADMIN.</info>');
        return Command::SUCCESS;
    }
}
