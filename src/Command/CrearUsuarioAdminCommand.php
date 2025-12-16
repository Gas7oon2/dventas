<?php


namespace App\Command;

use App\Entity\User; 
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crea un usuario administrador.',
)]
class CrearUsuarioAdminCommand extends Command
{
    private EntityManagerInterface $entityManager;
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher)
    {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Pedir datos por consola
        $email = $io->ask('Email del Dueño/Admin', 'admin@sistema.com');
        $password = $io->askHidden('Contraseña');

        $user = new User();
        $user->setEmail($email);

        // 1. Asignar el Rol de Administrador
        $user->setRoles(['ROLE_ADMIN']);

        // 2. Hashear la contraseña
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $password
        );
        $user->setPassword($hashedPassword);
        
        // 3. Guardar en la base de datos
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf('Usuario Dueño/Admin creado con éxito para: %s', $email));

        return Command::SUCCESS;
    }
}