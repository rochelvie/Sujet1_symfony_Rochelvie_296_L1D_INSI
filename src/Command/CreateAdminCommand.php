<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:create-admin', description: 'Créer un compte administrateur')]
class CreateAdminCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = trim((string) $io->ask('Adresse e-mail'));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('L’adresse e-mail est invalide.');
            return Command::INVALID;
        }

        if ($this->entityManager->getRepository(User::class)->findOneBy(['email' => $email])) {
            $io->error('Un compte utilise déjà cette adresse e-mail.');
            return Command::INVALID;
        }

        $question = new Question('Mot de passe');
        $question->setHidden(true);
        $question->setHiddenFallback(false);
        $password = (string) $this->getHelper('question')->ask($input, $output, $question);

        if (strlen($password) < 8) {
            $io->error('Le mot de passe doit contenir au moins 8 caractères.');
            return Command::INVALID;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf('Compte administrateur créé pour %s.', $email));
        return Command::SUCCESS;
    }
}