<?php
declare(strict_types=1);
require dirname(__DIR__) . '/helpers/Env.php';
Env::load(dirname(__DIR__) . '/.env');
require dirname(__DIR__) . '/config/constants.php';
require dirname(__DIR__) . '/config/database.php';
$pdo = db();

function seedUser(PDO $pdo, array $u): int
{
    $s = $pdo->prepare('SELECT id FROM users WHERE employee_id = ?');
    $s->execute([$u['employee_id']]);
    $existing = $s->fetchColumn();
    $hash = password_hash($u['password'], PASSWORD_BCRYPT);
    if ($existing) {
        $pdo->prepare('UPDATE users SET name=?, email=?, password=?, role=?, department_id=?, designation=?,
            joining_date=?, dob=?, gender=?, phone=?, address=?, status=?, salary=? WHERE id=?')
            ->execute([$u['name'], $u['email'], $hash, $u['role'], $u['dept'], $u['designation'], $u['joining'],
                $u['dob'], $u['gender'], $u['phone'], $u['address'], $u['status'], $u['salary'], (int)$existing]);
        return (int)$existing;
    }
    $pdo->prepare('INSERT INTO users (employee_id,name,email,password,role,department_id,designation,joining_date,dob,gender,phone,address,status,salary)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$u['employee_id'], $u['name'], $u['email'], $hash, $u['role'], $u['dept'], $u['designation'],
            $u['joining'], $u['dob'], $u['gender'], $u['phone'], $u['address'], $u['status'], $u['salary']]);
    return (int)$pdo->lastInsertId();
}

function seedBalance(PDO $pdo, int $userId, int $year): void
{
    $pdo->prepare('INSERT IGNORE INTO leave_balance (user_id,year,sick_total,sick_used,annual_total,annual_used,casual_total,casual_used)
        VALUES (?,?,10,0,10,0,10,0)')->execute([$userId, $year]);
}

function seedAttendance(PDO $pdo, int $userId, string $date, string $in, string $out, string $status): void
{
    $pdo->prepare('INSERT IGNORE INTO attendance (user_id,date,check_in,check_out,status) VALUES (?,?,?,?,?)')->execute([$userId, $date, $in, $out, $status]);
}

$year  = (int)date('Y');
$depts = ['Management' => 1, 'Human Resources' => 2, 'Engineering' => 3, 'Sales' => 4, 'Marketing' => 5, 'Finance' => 6, 'Operations' => 7];

if ((int)$pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn() === 0) {
    $i = 1;
    foreach ($depts as $dname => &$idVal) { $pdo->prepare('INSERT INTO departments (name) VALUES (?)')->execute([$dname]); $idVal = $i++; }
    unset($idVal);
}

$adminId = seedUser($pdo, ['employee_id'=>'ADM-0001','name'=>'Ali Raza','email'=>'superadmin@hrportal.com','password'=>'Admin@123','role'=>'super_admin','dept'=>$depts['Management'],'designation'=>'System Administrator','joining'=>"$year-01-01",'dob'=>'1990-05-15','gender'=>'male','phone'=>'0300-1111111','address'=>'Karachi','status'=>'Active','salary'=>250000]);
$bossId = seedUser($pdo, ['employee_id'=>'BOSS-001','name'=>'Muhammad Bilal','email'=>'boss@hrportal.com','password'=>'Boss@123','role'=>'boss','dept'=>$depts['Management'],'designation'=>'Chief Executive Officer','joining'=>"$year-01-05",'dob'=>'1985-03-21','gender'=>'male','phone'=>'0300-2222222','address'=>'Lahore','status'=>'Active','salary'=>800000]);
$hrId = seedUser($pdo, ['employee_id'=>'HR-0001','name'=>'Sana Malik','email'=>'hr@hrportal.com','password'=>'Hr@123','role'=>'hr','dept'=>$depts['Human Resources'],'designation'=>'HR Manager','joining'=>"$year-02-01",'dob'=>'1992-11-08','gender'=>'female','phone'=>'0300-3333333','address'=>'Islamabad','status'=>'Active','salary'=>180000]);
seedBalance($pdo, $adminId, $year);
seedBalance($pdo, $bossId, $year);
seedBalance($pdo, $hrId, $year);

$emps = [
 ['Emp One','employee1@hrportal.com','Engineering','Software Engineer','male','2023-01-10'], ['Emp Two','employee2@hrportal.com','Engineering','DevOps Engineer','male','2023-02-14'],
 ['Emp Three','employee3@hrportal.com','Engineering','QA Engineer','female','2023-03-05'], ['Emp Four','employee4@hrportal.com','Sales','Sales Executive','male','2023-04-18'],
 ['Emp Five','employee5@hrportal.com','Sales','Business Analyst','female','2023-05-22'], ['Emp Six','employee6@hrportal.com','Marketing','Marketing Specialist','female','2023-06-30'],
 ['Emp Seven','employee7@hrportal.com','Marketing','SEO Analyst','male','2023-07-11'], ['Emp Eight','employee8@hrportal.com','Finance','Accountant','female','2023-08-19'],
 ['Emp Nine','employee9@hrportal.com','Finance','Finance Analyst','male','2023-09-02'], ['Emp Ten','employee10@hrportal.com','Operations','Operations Manager','male','2023-10-27'],
 ['Emp Eleven','employee11@hrportal.com','Operations','Logistics Officer','male','2024-01-08'], ['Emp Twelve','employee12@hrportal.com','Human Resources','Recruiter','female','2024-02-16'],
 ['Emp Thirteen','employee13@hrportal.com','Engineering','Frontend Developer','male','2024-03-23'], ['Emp Fourteen','employee14@hrportal.com','Engineering','Backend Developer','male','2024-04-04'],
 ['Emp Fifteen','employee15@hrportal.com','Sales','Account Manager','female','2024-05-29'], ['Emp Sixteen','employee16@hrportal.com','Marketing','Content Writer','female','2024-06-12'],
 ['Emp Seventeen','employee17@hrportal.com','Finance','Payroll Officer','male','2024-07-21'], ['Emp Eighteen','employee18@hrportal.com','Operations','Procurement Officer','male','2024-08-09'],
 ['Emp Nineteen','employee19@hrportal.com','Engineering','Data Scientist','female','2024-09-15'], ['Emp Twenty','employee20@hrportal.com','Human Resources','HR Executive','female','2024-10-07'],
];

$firstNames = ['Ahmed','Fatima','Hassan','Ayesha','Omar','Zainab','Usman','Mariam','Karim','Rabia','Ibrahim','Noor','Salman','Hira','Tariq','Farah','Junaid','Amina','Sameer','Hina'];

$pdo->beginTransaction();
foreach ($emps as $i => $e) {
    [$name, $email, $dept, $desig, $gender, $joining] = $e;
    $num = str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT);
    $month = (int)date('n', strtotime($joining));
    $dob = date('Y-m-d', mktime(0, 0, 0, $month, (($i * 7) % 27) + 1, 1996));
    $id = seedUser($pdo, ['employee_id'=>"EMP-$year-$num",'name'=>$firstNames[$i] . ' ' . $name,'email'=>$email,'password'=>'Emp@123','role'=>'employee','dept'=>$depts[$dept],'designation'=>$desig,'joining'=>$joining,'dob'=>$dob,'gender'=>$gender,'phone'=>'03' . str_pad('0300' . $i, 8, '0', STR_PAD_LEFT),'address'=>'Demo address ' . ($i + 1),'status'=>($i % 5 === 0 ? 'Probation' : 'Active'),'salary'=>rand(60000, 150000)]);
    seedBalance($pdo, $id, $year);
    for ($d = 1; $d <= 10; $d++) {
        $dt = date('Y-m-d', strtotime("-{$d} day"));
        if (date('N', strtotime($dt)) >= 6) continue;
        $late = ($i % 4 === 0);
        seedAttendance($pdo, $id, $dt, $late ? '09:30' : '08:5' . (($d % 9) + 1), '17:4' . (($d % 8) + 1), $late ? 'late' : 'present');
    }
}
$pdo->commit();

echo "Seed completed successfully.\n";
echo "Super Admin: superadmin@hrportal.com / Admin@123\n";
echo "Boss: boss@hrportal.com / Boss@123\n";
echo "HR: hr@hrportal.com / Hr@123\n";
echo "Employees: employee1@hrportal.com .. / Emp@123\n";