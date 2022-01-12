<?php

namespace Supersonic\AmeiseLaravelSocialiteProvider;

use SocialiteProviders\Manager\OAuth2\User as BaseUser;

class User extends BaseUser
{

    public string $broker_id;
    public string $broker_name;

    public string $first_name;
    public string $last_name;
    public string $gender;

    public function getBrokerId(): string
    {
        return $this->broker_id;
    }

    public function getBrokerName(): string
    {
        return $this->broker_name;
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
