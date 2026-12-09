<?php 

class Technician extends User
{
    private string $speciality;

    public function __construct(
        int $id,
        string $firstname,
        string $lastname,
        string $email,
        string $speciality
    ) {
        parent::__construct(
            $id,
            $firstname,
            $lastname,
            $email
        );
        $this->speciality = $speciality;
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}