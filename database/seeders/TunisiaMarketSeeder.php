<?php

namespace Database\Seeders;

use App\Importing\JobKey;
use App\Models\Application;
use App\Models\Candidate;
use App\Models\City;
use App\Models\Company;
use App\Models\Field;
use App\Models\Opportunity;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Made-up companies, members, roles and applications in Tunisia, to see the site as if people used it.
// Local only: php artisan db:seed --class=TunisiaMarketSeeder. Every account uses the password "password".
// Nothing here is real: companies use .example sites, people use @example.com emails. Repeat runs add nothing new.
class TunisiaMarketSeeder extends Seeder
{
    use WithoutModelEvents;

    private const NOTE = "\n\nMade-up role for the local demo. No real company or vacancy is behind it.";

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Made-up data is only seeded in local or testing environments.');
        }
        mt_srand(7);

        DB::transaction(function () {
            $companies = collect($this->companies())->mapWithKeys(fn ($data, $key) => [$key => $this->company($data)]);
            $people = collect($this->people())->map(fn ($data) => $this->candidate($data));

            $roles = collect($this->roles())->map(function ($role, $index) use ($companies, $people) {
                $sharer = isset($role['shared']) ? $people[$role['shared']]->user : null;
                return $this->role($companies[$role['company']], $role, $sharer);
            })->filter();

            foreach ($roles->where('application_mode', 'internal') as $role) {
                $this->applications($role, $people);
            }
            foreach ($people as $candidate) {
                $candidate->likes()->syncWithoutDetaching($roles->random(min(4, $roles->count()))->pluck('id')->all());
            }
        });
    }

    private function company(array $data): Company
    {
        $domain = Str::slug($data['name'], '').'.example';
        $company = Company::firstOrNew(['domain' => $domain]);
        if (! $company->exists) {
            $company->forceFill([
                'name' => $data['name'], 'website' => 'https://'.$domain, 'domain' => $domain,
                'about' => $data['about'].' Made-up company for the local demo.',
                'city_id' => $data['city'] ? City::firstOrCreate(['name' => $data['city']])->id : null,
                'country_code' => $data['country'] ?? 'TN', 'location' => $data['location'] ?? $data['city'],
                'size' => $data['size'] ?? null, 'founded_year' => $data['founded'] ?? null,
            ])->save();
        }
        if (($data['account'] ?? false) && ! $company->user()->exists()) {
            $this->account('hr@'.$domain, $data['name'], 'company', $company->id);
        }

        return $company;
    }

    private function candidate(array $data): Candidate
    {
        [$name, $headline, $field, $city, $years, $skills] = $data;
        $email = Str::slug($name, '.').'@example.com';
        $user = User::where('email', $email)->first();
        if ($user?->userable instanceof Candidate) { return $user->userable; }

        $candidate = new Candidate();
        $candidate->forceFill([
            'headline' => $headline,
            'about' => "{$headline}. Based in {$city}. Made-up profile for the local demo.",
            'field_id' => Field::where('name', $field)->value('id'),
            'city_id' => City::firstOrCreate(['name' => $city])->id,
            'country_code' => 'TN', 'location' => "{$city}, Tunisia",
            'experience_years' => $years,
            'languages' => ['Arabic', 'French', 'English'],
            'education' => [['school' => $years > 3 ? 'ENIT' : 'INSAT', 'degree' => $years > 0 ? 'Engineering degree' : 'Final-year student', 'field' => $field, 'start' => (2021 - $years).'-09', 'end' => (2026 - $years).'-06']],
            'experience' => $years > 0 ? [['title' => $headline, 'company' => 'A company in '.$city, 'location' => $city, 'start' => (2026 - $years).'-09', 'end' => null, 'current' => true]] : [],
            'preferences' => ['kinds' => $years > 0 ? ['job'] : ['internship', 'job'], 'countries' => ['TN']],
            // About half of the profiles are public in the Talent directory.
            'public_status' => mt_rand(0, 1) ? 'approved' : null,
            'public_reviewed_at' => now()->subDays(mt_rand(1, 30)),
        ])->save();
        $candidate->skills()->sync($this->skills($skills));
        $this->account($email, $name, 'candidate', $candidate->id, Str::slug($name));

        return $candidate;
    }

    private function account(string $email, string $name, string $type, int $id, ?string $username = null): User
    {
        $user = new User(['email' => $email, 'name' => $name, 'password' => Hash::make('password')]);
        $user->forceFill([
            'username' => $username ? Str::limit($username, 30, '') : null,
            'email_verified_at' => now(), 'terms_accepted_at' => now(), 'locale' => mt_rand(0, 1) ? 'fr' : 'en',
            'userable_type' => $type, 'userable_id' => $id, 'is_admin' => false,
        ])->save();

        return $user;
    }

    private function role(Company $company, array $role, ?User $sharer): ?Opportunity
    {
        if (Opportunity::where('company_id', $company->id)->where('title', $role['title'])->exists()) { return null; }

        $posted = now()->subDays($role['days'])->subHours(mt_rand(0, 9));
        $city = $role['city'] ?? $company->city?->name;
        $data = [
            'title' => $role['title'], 'kind' => $role['kind'], 'origin' => 'native', 'status' => 'open', 'publication_status' => 'published',
            'company_id' => $company->id, 'posted_by_id' => $sharer?->id ?? $company->user?->id,
            'application_mode' => $sharer || ! $company->user()->exists() ? 'external' : 'internal',
            'application_url' => $sharer || ! $company->user()->exists() ? $company->website.'/careers/'.Str::slug($role['title']) : null,
            'field_id' => Field::where('name', $role['field'])->value('id'),
            'city_id' => $city && ($role['country'] ?? 'TN') === 'TN' ? City::firstOrCreate(['name' => $city])->id : null,
            'country_code' => $role['country'] ?? 'TN',
            'location' => $role['location'] ?? ($city ? "{$city}, Tunisia" : null),
            'work_type' => $role['mode'] ?? 'onsite', 'seniority' => $role['level'] ?? null,
            'program_type' => $role['program'] ?? null, 'duration_weeks' => $role['weeks'] ?? null,
            'employment_types' => [$role['kind'] === 'internship' ? 'INTERN' : ($role['type'] ?? 'FULL_TIME')],
            'applicant_scope' => $role['scope'] ?? 'local', 'eligible_countries' => $role['eligible'] ?? [],
            'remote_scope' => $role['remote_scope'] ?? null,
            'relocation' => $role['relocation'] ?? 'no', 'visa_sponsorship' => $role['visa'] ?? 'no',
            'language' => $role['lang'] ?? 'fr', 'attachments' => [],
            'description' => $this->description($company, $role),
        ];
        if (isset($role['pay'])) {
            [$min, $max] = $role['pay'];
            $data += ['pay_min' => $min, 'pay_max' => $max, 'pay_currency' => $role['currency'] ?? 'TND', 'pay_unit' => 'month', 'compensation_status' => 'paid'];
        }
        $data['remote_eligibility'] = Opportunity::tunisiaEligibility($data) ?? 'unknown';

        $opportunity = new Opportunity();
        $opportunity->forceFill([
            ...$data,
            'slug' => Str::limit(Str::slug($role['title']), 180, ''),
            'job_key' => JobKey::key($company->name, $role['title'], $data['location']),
            'first_seen_at' => $posted, 'content_updated_at' => $posted, 'posted_at' => $posted, 'added_at' => $posted,
            'created_at' => $posted, 'updated_at' => $posted,
        ])->save();
        $opportunity->skills()->sync($this->skills($role['skills']));

        return $opportunity;
    }

    private function description(Company $company, array $role): string
    {
        $about = Str::before($company->about, ' Made-up');
        $work = collect($role['do'])->map(fn ($line) => "- {$line}")->implode("\n");
        $need = collect($role['need'])->map(fn ($line) => "- {$line}")->implode("\n");
        [$intro, $doing, $asking] = ($role['lang'] ?? 'fr') === 'fr'
            ? ["{$company->name} : {$about}", 'Vos missions :', 'Votre profil :']
            : ["{$company->name}: {$about}", 'What you will do:', 'What we look for:'];

        return "{$intro}\n\n{$doing}\n{$work}\n\n{$asking}\n{$need}".self::NOTE;
    }

    // Two to six people apply to each role that takes applications on the site.
    private function applications(Opportunity $role, $people): void
    {
        $statuses = ['submitted', 'submitted', 'review', 'review', 'interview', 'offer', 'closed'];
        foreach ($people->shuffle()->take(mt_rand(2, 6)) as $candidate) {
            $days = mt_rand(0, max(0, (int) $role->posted_at->diffInDays(now())));
            Application::forceCreate([
                'candidate_id' => $candidate->id, 'opportunity_id' => $role->id, 'company_id' => $role->company_id,
                'channel' => 'internal', 'status' => $statuses[array_rand($statuses)],
                'message' => 'I would like to join your team for this role. My profile and CV are attached.',
                'cover_letter' => "Bonjour,\n\nJe souhaite postuler à l’offre « {$role->title} ». Mon profil correspond à ce que vous cherchez, et je serais ravi d’en parler avec vous.\n\nCordialement,\n".$candidate->user?->name,
                'attachments' => [], 'applied_at' => now()->subDays($days)->toDateString(),
                'created_at' => now()->subDays($days), 'updated_at' => now()->subDays(max(0, $days - 1)),
            ]);
        }
    }

    private function skills(array $names): array
    {
        return Skill::whereIn('name', $names)->pluck('id')->all();
    }

    private function companies(): array
    {
        return [
            'medina' => ['name' => 'Medinasoft Labs', 'city' => 'Tunis', 'location' => 'Les Berges du Lac 2, Tunis', 'size' => '51-200', 'founded' => 2014, 'account' => true, 'about' => 'Builds web and mobile apps for banks, insurers and retailers in Tunisia and North Africa.'],
            'carthage' => ['name' => 'Carthage Insight', 'city' => 'Tunis', 'size' => '11-50', 'founded' => 2018, 'about' => 'Data and business intelligence consultancy helping Tunisian companies read their numbers.'],
            'jasmin' => ['name' => 'Yasmine Pay', 'city' => 'Ariana', 'location' => 'Technopole El Ghazala, Ariana', 'size' => '11-50', 'founded' => 2020, 'account' => true, 'about' => 'Mobile payments and wallets for shops and freelancers across Tunisia.'],
            'sahel' => ['name' => 'Sahel Apps Studio', 'city' => 'Sousse', 'size' => '11-50', 'founded' => 2017, 'account' => true, 'about' => 'Mobile app studio in Sousse working with clients in Tunisia and Europe.'],
            'oasis' => ['name' => 'Oasis Hosting', 'city' => 'Sfax', 'size' => '11-50', 'founded' => 2012, 'about' => 'Cloud hosting, backups and managed servers for Tunisian businesses.'],
            'byrsa' => ['name' => 'Byrsa Cyber', 'city' => 'Tunis', 'size' => '11-50', 'founded' => 2019, 'account' => true, 'about' => 'Security audits, penetration tests and training for companies and public bodies.'],
            'kerkouane' => ['name' => 'Kerkouane Embedded', 'city' => 'Monastir', 'size' => '201-500', 'founded' => 2009, 'about' => 'Embedded software and electronics for car makers and industrial clients.'],
            'zitouna' => ['name' => 'Zitouna Market', 'city' => 'Tunis', 'size' => '501-1000', 'founded' => 2005, 'account' => true, 'about' => 'A chain of neighbourhood shops with an online store and home delivery.'],
            'cap' => ['name' => 'Cap Bon Digital', 'city' => 'Nabeul', 'size' => '2-10', 'founded' => 2021, 'about' => 'Digital marketing agency for hotels, restaurants and local brands.'],
            'bizerte' => ['name' => 'Port Logic', 'city' => 'Bizerte', 'size' => '11-50', 'founded' => 2016, 'about' => 'Software for ports, warehouses and shipping companies.'],
            'nordlys' => ['name' => 'Nordlys Studio', 'city' => null, 'country' => 'NO', 'location' => 'Oslo, Norway', 'size' => '11-50', 'founded' => 2015, 'about' => 'A remote-first product studio that hires engineers in Africa and Europe.'],
            'rhein' => ['name' => 'Rheinwerk Daten', 'city' => null, 'country' => 'DE', 'location' => 'Berlin, Germany', 'size' => '51-200', 'founded' => 2011, 'about' => 'Data platform company in Berlin that sponsors work visas and helps people move.'],
        ];
    }

    // Name, headline, field, city, years of experience, skills.
    private function people(): array
    {
        return [
            ['Yassine Ben Ali', 'Full-stack developer', 'Web Development', 'Tunis', 3, ['Laravel', 'PHP', 'React', 'SQL', 'Git']],
            ['Amira Trabelsi', 'Data analyst', 'Data Science & AI', 'Ariana', 2, ['Python', 'SQL', 'Power BI', 'Excel']],
            ['Aziz Gharbi', 'Computer engineering student looking for a PFE', 'Software Engineering', 'Sousse', 0, ['Java', 'Angular', 'Git']],
            ['Ines Jaziri', 'Mobile developer', 'Mobile Development', 'Sfax', 4, ['Flutter', 'Kotlin', 'Swift', 'Git']],
            ['Oussama Mejri', 'DevOps engineer', 'DevOps & Cloud', 'Tunis', 5, ['Docker', 'Kubernetes', 'Linux', 'AWS', 'Terraform']],
            ['Rania Ben Salah', 'UI and UX designer', 'Web Development', 'Tunis', 2, ['Figma']],
            ['Skander Haddad', 'Security analyst', 'Cybersecurity', 'Ariana', 3, ['Linux', 'Python']],
            ['Mariem Chaabane', 'Final-year data science student', 'Data Science & AI', 'Monastir', 0, ['Python', 'Machine Learning', 'SQL']],
            ['Wassim Toumi', 'Backend developer', 'Software Engineering', 'Tunis', 6, ['Java', 'Node.js', 'SQL', 'Docker']],
            ['Sarra Ayari', 'Digital marketing specialist', 'Digital Marketing', 'Nabeul', 3, ['SEO', 'Excel']],
            ['Achraf Dridi', 'Network engineer', 'Network & Systems', 'Bizerte', 4, ['Linux', 'Azure']],
            ['Eya Hammami', 'Junior accountant', 'Finance & Accounting', 'Sfax', 1, ['Excel']],
            ['Firas Khelifi', 'Embedded systems student', 'Embedded Systems', 'Monastir', 0, ['C#', 'Python', 'Linux']],
            ['Yosra Mansouri', '.NET developer', 'Software Engineering', 'Tunis', 4, ['C#', '.NET', 'Angular', 'SQL']],
            ['Karim Sassi', 'Business intelligence developer', 'Business Intelligence', 'Tunis', 5, ['Power BI', 'SQL', 'Python']],
            ['Lina Ferchichi', 'Front-end developer', 'Web Development', 'Ariana', 1, ['React', 'TypeScript', 'Figma']],
            ['Bilel Mzoughi', 'Software engineering student', 'Software Engineering', 'Sousse', 0, ['Java', 'Python', 'Git']],
            ['Chaima Riahi', 'Python developer', 'Data Science & AI', 'Tunis', 2, ['Python', 'Django', 'SQL']],
            ['Ghassen Belhadj', 'Symfony developer', 'Web Development', 'Sfax', 3, ['Symfony', 'PHP', 'SQL']],
            ['Hiba Saidi', 'Marketing student looking for an internship', 'Digital Marketing', 'Sousse', 0, ['SEO']],
        ];
    }

    // Roles from the companies above; "shared" is the person (index in people()) who shared it.
    private function roles(): array
    {
        return [
            ['company' => 'medina', 'title' => 'Développeur Full-Stack Laravel / Vue.js', 'kind' => 'job', 'field' => 'Web Development', 'mode' => 'hybrid', 'level' => 'mid', 'pay' => [2800, 3600], 'days' => 2, 'skills' => ['Laravel', 'PHP', 'SQL', 'Git'],
                'do' => ['Développer de nouvelles fonctionnalités, de la base de données à l’interface', 'Relire le code de l’équipe', 'Échanger avec les clients sur leurs besoins'], 'need' => ['2 ans ou plus avec Laravel', 'Bonne maîtrise de SQL', 'Français et anglais écrits']],
            ['company' => 'medina', 'title' => 'Stage PFE : application mobile Flutter', 'kind' => 'internship', 'field' => 'Mobile Development', 'program' => 'pfe', 'weeks' => 24, 'pay' => [500, 500], 'days' => 1, 'skills' => ['Flutter', 'Git'],
                'do' => ['Concevoir et développer une application mobile pour un client bancaire', 'Écrire les tests et la documentation', 'Présenter votre travail chaque semaine'], 'need' => ['Étudiant(e) en dernière année d’ingénierie', 'Bases de Flutter ou d’un autre framework mobile']],
            ['company' => 'medina', 'title' => 'QA Engineer', 'kind' => 'job', 'field' => 'Software Engineering', 'mode' => 'onsite', 'level' => 'entry', 'pay' => [1800, 2300], 'days' => 9, 'lang' => 'en', 'skills' => ['Git', 'SQL'],
                'do' => ['Write and run test plans for web and mobile releases', 'Automate the most common checks', 'Report bugs clearly to developers'], 'need' => ['A first year in testing, or a strong final-year project', 'Care for detail']],
            ['company' => 'carthage', 'title' => 'Consultant BI Power BI', 'kind' => 'job', 'field' => 'Business Intelligence', 'mode' => 'hybrid', 'level' => 'mid', 'days' => 4, 'skills' => ['Power BI', 'SQL', 'Excel'], 'shared' => 1,
                'do' => ['Construire des tableaux de bord pour nos clients', 'Modéliser les données avec SQL', 'Former les équipes clientes'], 'need' => ['3 ans d’expérience en BI', 'Power BI et SQL']],
            ['company' => 'carthage', 'title' => 'Stage d’été : analyse de données', 'kind' => 'internship', 'field' => 'Data Science & AI', 'program' => 'summer', 'weeks' => 8, 'days' => 6, 'skills' => ['Python', 'SQL'], 'shared' => 7,
                'do' => ['Nettoyer et explorer des jeux de données clients', 'Préparer des graphiques clairs'], 'need' => ['Étudiant(e) en data, statistiques ou informatique', 'Python et SQL']],
            ['company' => 'jasmin', 'title' => 'Backend Engineer (Node.js)', 'kind' => 'job', 'field' => 'Software Engineering', 'mode' => 'hybrid', 'level' => 'senior', 'pay' => [4500, 6000], 'days' => 3, 'lang' => 'en', 'skills' => ['Node.js', 'TypeScript', 'SQL', 'Docker'],
                'do' => ['Build the payment APIs used by thousands of shops', 'Keep the platform fast and safe', 'Mentor two junior developers'], 'need' => ['5+ years building backend services', 'Experience with payments or banking is a plus']],
            ['company' => 'jasmin', 'title' => 'Product Designer', 'kind' => 'job', 'field' => 'Web Development', 'mode' => 'onsite', 'level' => 'mid', 'pay' => [2500, 3200], 'days' => 12, 'lang' => 'en', 'skills' => ['Figma'],
                'do' => ['Design the wallet app and the shop dashboard', 'Test designs with real shop owners'], 'need' => ['A portfolio of shipped mobile or web products', 'Figma']],
            ['company' => 'jasmin', 'title' => 'Stage PFE : détection de fraude par machine learning', 'kind' => 'internship', 'field' => 'Data Science & AI', 'program' => 'pfe', 'weeks' => 24, 'pay' => [600, 600], 'days' => 5, 'skills' => ['Python', 'Machine Learning'],
                'do' => ['Étudier les transactions suspectes', 'Entraîner et tester des modèles de détection'], 'need' => ['Dernière année en data science ou génie logiciel', 'Python et bases de machine learning']],
            ['company' => 'sahel', 'title' => 'Développeur Mobile Flutter', 'kind' => 'job', 'field' => 'Mobile Development', 'mode' => 'onsite', 'level' => 'mid', 'pay' => [2200, 3000], 'days' => 7, 'skills' => ['Flutter', 'Git'],
                'do' => ['Développer des applications pour nos clients en Tunisie et en Europe', 'Publier sur l’App Store et Google Play'], 'need' => ['2 ans avec Flutter', 'Une application publiée']],
            ['company' => 'sahel', 'title' => 'iOS Developer (Swift)', 'kind' => 'job', 'field' => 'Mobile Development', 'mode' => 'hybrid', 'level' => 'senior', 'pay' => [3500, 4800], 'days' => 15, 'lang' => 'en', 'skills' => ['Swift', 'Git'],
                'do' => ['Lead the iOS side of two client apps', 'Review code and plan releases'], 'need' => ['4+ years with Swift', 'Clear English']],
            ['company' => 'sahel', 'title' => 'Stage d’été : développement mobile', 'kind' => 'internship', 'field' => 'Mobile Development', 'program' => 'summer', 'weeks' => 8, 'pay' => [400, 400], 'days' => 3, 'skills' => ['Kotlin', 'Flutter'],
                'do' => ['Construire une petite fonctionnalité avec un mentor'], 'need' => ['Étudiant(e) en informatique']],
            ['company' => 'oasis', 'title' => 'Ingénieur DevOps', 'kind' => 'job', 'field' => 'DevOps & Cloud', 'mode' => 'hybrid', 'level' => 'mid', 'days' => 8, 'skills' => ['Docker', 'Kubernetes', 'Linux', 'Terraform'], 'shared' => 4,
                'do' => ['Faire tourner nos serveurs et nos sauvegardes', 'Automatiser les déploiements'], 'need' => ['Linux et Docker en production', 'Être d’astreinte une semaine par mois']],
            ['company' => 'oasis', 'title' => 'Technicien support N2', 'kind' => 'job', 'field' => 'Network & Systems', 'mode' => 'onsite', 'level' => 'entry', 'pay' => [1300, 1600], 'days' => 11, 'skills' => ['Linux'], 'shared' => 10,
                'do' => ['Répondre aux demandes des clients', 'Résoudre les incidents serveur simples'], 'need' => ['Un diplôme en réseaux ou systèmes', 'Patience et clarté au téléphone']],
            ['company' => 'byrsa', 'title' => 'Pentester Junior', 'kind' => 'job', 'field' => 'Cybersecurity', 'mode' => 'onsite', 'level' => 'entry', 'pay' => [2000, 2600], 'days' => 2, 'skills' => ['Linux', 'Python'],
                'do' => ['Participer aux tests d’intrusion de nos clients', 'Rédiger des rapports clairs'], 'need' => ['Certifications ou CTF appréciés', 'Bases solides en réseaux']],
            ['company' => 'byrsa', 'title' => 'Stage PFE : plateforme de sensibilisation à la sécurité', 'kind' => 'internship', 'field' => 'Cybersecurity', 'program' => 'pfe', 'weeks' => 20, 'pay' => [450, 450], 'days' => 10, 'skills' => ['Python', 'React'],
                'do' => ['Développer une plateforme de quiz et de faux e-mails d’hameçonnage'], 'need' => ['Dernière année d’ingénierie', 'Intérêt pour la sécurité']],
            ['company' => 'kerkouane', 'title' => 'Ingénieur logiciel embarqué', 'kind' => 'job', 'field' => 'Embedded Systems', 'mode' => 'onsite', 'level' => 'mid', 'days' => 6, 'skills' => ['C#', 'Linux'], 'shared' => 12,
                'do' => ['Développer le logiciel de calculateurs automobiles', 'Tester sur banc'], 'need' => ['C embarqué', 'Normes automobiles appréciées']],
            ['company' => 'kerkouane', 'title' => 'Stage PFE : banc de test embarqué', 'kind' => 'internship', 'field' => 'Embedded Systems', 'program' => 'pfe', 'weeks' => 24, 'days' => 14, 'skills' => ['Python', 'Linux'], 'shared' => 12,
                'do' => ['Automatiser un banc de test de cartes électroniques'], 'need' => ['Dernière année en électronique ou informatique industrielle']],
            ['company' => 'zitouna', 'title' => 'Responsable marketing digital', 'kind' => 'job', 'field' => 'Digital Marketing', 'mode' => 'onsite', 'level' => 'senior', 'pay' => [3000, 4000], 'days' => 4, 'skills' => ['SEO'],
                'do' => ['Piloter nos campagnes en ligne et les réseaux sociaux', 'Suivre les ventes du site'], 'need' => ['5 ans en marketing digital', 'Expérience dans la distribution appréciée']],
            ['company' => 'zitouna', 'title' => 'Comptable', 'kind' => 'job', 'field' => 'Finance & Accounting', 'mode' => 'onsite', 'level' => 'mid', 'pay' => [1800, 2400], 'days' => 13, 'skills' => ['Excel'],
                'do' => ['Tenir la comptabilité de nos magasins', 'Préparer les déclarations fiscales'], 'need' => ['Diplôme en comptabilité', '3 ans d’expérience']],
            ['company' => 'zitouna', 'title' => 'Développeur Web Symfony', 'kind' => 'job', 'field' => 'Web Development', 'mode' => 'hybrid', 'level' => 'mid', 'pay' => [2500, 3200], 'days' => 1, 'skills' => ['Symfony', 'PHP', 'SQL'],
                'do' => ['Faire évoluer notre boutique en ligne', 'Connecter le site aux stocks des magasins'], 'need' => ['2 ans avec Symfony']],
            ['company' => 'zitouna', 'title' => 'Stage d’été : marketing digital', 'kind' => 'internship', 'field' => 'Digital Marketing', 'program' => 'summer', 'weeks' => 8, 'pay' => [350, 350], 'days' => 5, 'skills' => ['SEO'],
                'do' => ['Préparer des contenus pour nos réseaux sociaux'], 'need' => ['Étudiant(e) en marketing ou communication']],
            ['company' => 'cap', 'title' => 'Community manager', 'kind' => 'job', 'field' => 'Digital Marketing', 'mode' => 'hybrid', 'level' => 'entry', 'pay' => [1200, 1500], 'days' => 3, 'skills' => ['SEO'], 'shared' => 9, 'type' => 'PART_TIME',
                'do' => ['Animer les pages de nos clients hôteliers', 'Écrire des publications en français et en arabe'], 'need' => ['Une première expérience en agence']],
            ['company' => 'bizerte', 'title' => 'Développeur .NET', 'kind' => 'job', 'field' => 'Software Engineering', 'mode' => 'onsite', 'level' => 'mid', 'days' => 9, 'skills' => ['C#', '.NET', 'SQL'], 'shared' => 13,
                'do' => ['Développer notre logiciel de gestion portuaire'], 'need' => ['3 ans avec .NET', 'Bonne maîtrise de SQL Server']],
            ['company' => 'nordlys', 'title' => 'Senior Frontend Engineer (React)', 'kind' => 'job', 'field' => 'Web Development', 'mode' => 'remote', 'level' => 'senior', 'country' => 'NO', 'location' => 'Remote', 'scope' => 'listed', 'eligible' => ['TN', 'MA', 'EG', 'PT', 'ES'], 'remote_scope' => 'Africa and Southern Europe', 'pay' => [3500, 4500], 'currency' => 'EUR', 'days' => 2, 'lang' => 'en', 'skills' => ['React', 'TypeScript'], 'shared' => 15,
                'do' => ['Build the web apps our clients use every day', 'Work with designers on a small, calm team'], 'need' => ['5+ years with React and TypeScript', 'Good written English']],
            ['company' => 'rhein', 'title' => 'Data Engineer (visa and relocation)', 'kind' => 'job', 'field' => 'Data Science & AI', 'mode' => 'onsite', 'level' => 'mid', 'country' => 'DE', 'location' => 'Berlin, Germany', 'relocation' => 'yes', 'visa' => 'yes', 'pay' => [5000, 6200], 'currency' => 'EUR', 'days' => 5, 'lang' => 'en', 'skills' => ['Python', 'SQL', 'AWS'], 'shared' => 4,
                'do' => ['Build the pipelines that feed our data platform', 'Move with help for your visa, flight and first month'], 'need' => ['3+ years as a data engineer', 'Python and SQL']],
        ];
    }
}
