<?php

namespace Supersonic\AmeiseLaravelSocialiteProvider;

use SocialiteProviders\Manager\OAuth2\User as BaseUser;

class User extends BaseUser
{

    public string $broker_id;

    public string $company_id;
    public string $company;

    public string $first_name;
    public string $last_name;
    public string $gender;

    public function getBrokerId(): string
    {
        return $this->broker_id;
    }

    public function getCompanyId(): string
    {
        return $this->company_id;
    }

    public function getCompany(): string
    {
        return $this->company;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

}
