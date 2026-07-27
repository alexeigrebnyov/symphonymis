<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\CareModel;
use App\Entity\ClinicalConclusion;
use App\Entity\Consultation;
use App\Entity\ModelTemplate;
use App\Entity\Patient;
use App\Enum\PatientSex;
use App\Repository\CareModelRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:demo-data',
    description: 'Создаёт безопасный набор вымышленных данных для изучения приложения.',
)]
final class LoadDemoDataCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CareModelRepository $careModels,
        private readonly PatientRepository $patients,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if ($this->patients->findOneBy(['medicalRecordNumber' => 'DEMO-001']) !== null) {
            $io->note('Демо-данные уже существуют; повторная загрузка не требуется.');

            return Command::SUCCESS;
        }

        $careModel = $this->careModels->findOneBy(['code' => 'PRIMARY_VISIT'])
            ?? (new CareModel())
                ->setCode('PRIMARY_VISIT')
                ->setName('Первичный врачебный приём')
                ->setFormTitle('Протокол первичного приёма')
                ->setApprovalRequired(true);

        $template = (new ModelTemplate())
            ->setCareModel($careModel)
            ->setSourceTemplateId(1001)
            ->setLanguage('ru')
            ->setFormula('Жалобы: {{ reason }}');

        $patient = (new Patient())
            ->setMedicalRecordNumber('DEMO-001')
            ->setLastName('Иванова')
            ->setFirstName('Анна')
            ->setMiddleName('Сергеевна')
            ->setSex(PatientSex::Female)
            ->setBirthDate(new \DateTimeImmutable('1990-04-12'))
            ->setPhone('+7 900 000-00-00')
            ->setEmail('demo@example.test');

        $consultation = (new Consultation())
            ->setPatient($patient)
            ->setCareModel($careModel)
            ->setConsultationDate(new \DateTimeImmutable('today 10:00'))
            ->setReason('Учебный профилактический приём.')
            ->setHistory('Демонстрационная запись без реальных медицинских данных.')
            ->setExamination('Общее состояние удовлетворительное.');

        $conclusion = (new ClinicalConclusion())
            ->setConsultation($consultation)
            ->setAdditionalDiagnoses('Демонстрационное заключение.')
            ->setExaminationPlan('Плановый контроль по учебному сценарию.')
            ->setFollowUp('Через 12 месяцев.');

        foreach ([$careModel, $template, $patient, $consultation, $conclusion] as $entity) {
            $this->entityManager->persist($entity);
        }
        $this->entityManager->flush();

        $io->success('Демо-модель, пациент, приём и заключение созданы.');

        return Command::SUCCESS;
    }
}
