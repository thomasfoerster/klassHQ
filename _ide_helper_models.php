<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\Student|null $student
 * @property-read \App\Models\StudentTeachingAgreement|null $teachingAgreement
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Appointment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Appointment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Appointment query()
 */
	class Appointment extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static Company create(array $attributes = [])
 * @method static Company|null find($id)
 * @method static Company findOrFail($id)
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string|null $street
 * @property string|null $zipcode
 * @property string|null $city
 * @property string|null $country_code
 * @property string|null $vat_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inventory> $inventories
 * @property-read int|null $inventories_count
 * @property-read \App\Models\CompanySettings|null $settings
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Student> $students
 * @property-read int|null $students_count
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WaitingListEntry> $waitingListEntries
 * @property-read int|null $waiting_list_entries_count
 * @method static \Database\Factories\CompanyFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereStreet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereVatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereZipcode($value)
 */
	class Company extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $company_id
 * @property bool $waitinglist_active
 * @property string $waitinglist_slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company $company
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereWaitinglistActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CompanySettings whereWaitinglistSlug($value)
 */
	class CompanySettings extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $student_id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $street
 * @property string|null $zipcode
 * @property string|null $city
 * @property string|null $countryCode
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company $company
 * @property-read \App\Models\Student $student
 * @method static \Database\Factories\GuardianFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereStreet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guardian whereZipcode($value)
 */
	class Guardian extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $description
 * @property string|null $image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInventoryLending> $lendings
 * @property-read int|null $lendings_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereUuid($value)
 */
	class Inventory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $street
 * @property string|null $zipcode
 * @property string|null $city
 * @property string|null $countryCode
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAttendance> $attendances
 * @property-read int|null $attendances_count
 * @property-read \App\Models\Company $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Guardian> $guardians
 * @property-read int|null $guardians_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentInventoryLending> $lendings
 * @property-read int|null $lendings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentTeachingAgreement> $teachingAgreements
 * @property-read int|null $teaching_agreements_count
 * @method static \Database\Factories\StudentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereStreet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student whereZipcode($value)
 */
	class Student extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon $date
 * @property \Illuminate\Support\Carbon $time
 * @property string $status
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentAttendance whereUuid($value)
 */
	class StudentAttendance extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property int $student_id
 * @property int $inventory_id
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property \Illuminate\Support\Carbon|null $return_date
 * @property string|null $return_comment
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Inventory $inventory
 * @property-read \App\Models\Student $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereInventoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereReturnComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereReturnDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentInventoryLending whereUuid($value)
 */
	class StudentInventoryLending extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $student_id
 * @property int $company_id
 * @property string $title
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property string $interval
 * @property int $weekday
 * @property \Illuminate\Support\Carbon $time
 * @property int $duration
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentTeachingAppointment> $appointments
 * @property-read int|null $appointments_count
 * @property-read \App\Models\Student $student
 * @method static \Database\Factories\StudentTeachingAgreementFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereInterval($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAgreement whereWeekday($value)
 */
	class StudentTeachingAgreement extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $student_teaching_agreement_id
 * @property int $student_id
 * @property int $company_id
 * @property \Illuminate\Support\Carbon $date
 * @property \Illuminate\Support\Carbon $time
 * @property int $duration
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company $company
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\StudentTeachingAgreement $teachingAgreement
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereStudentTeachingAgreementId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentTeachingAppointment whereUuid($value)
 */
	class StudentTeachingAppointment extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static User create(array $attributes = [])
 * @method static User|null find($id)
 * @method static User findOrFail($id)
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $locale
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLocale($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $uuid
 * @property int $company_id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $street
 * @property string|null $zipcode
 * @property string|null $city
 * @property string|null $country_code
 * @property string $teaching_lesson
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company $company
 * @method static \Database\Factories\WaitingListEntryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereCountryCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereStreet($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereTeachingLesson($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WaitingListEntry whereZipcode($value)
 */
	class WaitingListEntry extends \Eloquent {}
}

