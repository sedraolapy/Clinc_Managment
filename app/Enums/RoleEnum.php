<?php

namespace App\Enums;

enum RoleEnum : String
{
    case ADMIN = 'admin';
    case DOCTOR = 'doctor';
    case PATIENT = 'patient';
}
