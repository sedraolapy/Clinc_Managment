<?php

namespace App\Enums;

enum PermissionEnum : String
{
    case MANAGE_DOCTORS = 'manage doctors';
    case MANAGE_PATIENTS = 'manage patients';
    case VIEW_APPOINTMENTS = 'view appointments';
    case UPDATE_APPOINTMENT_STATUS = 'update appointment status';
    case BOOK_APPOINTMENT = 'book appointment';
    case VIEW_OWN_APPOINTMENTS = 'view own appointments';
}
