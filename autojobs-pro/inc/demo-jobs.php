<?php
/**
 * Additional bilingual demo jobs, imported alongside the core set so a fresh
 * install opens with a full, varied job archive.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extra demo jobs dataset (bilingual).
 *
 * @return array<int,array<string,mixed>>
 */
function autojobs_demo_jobs_extra() {
	return array(
		array(
			'slug' => 'backend-developer-remote', 'category' => 'it-software', 'location' => 'remote', 'type' => 'full-time',
			'salary' => '$3,000 – $4,500 / month', 'salary_ar' => '3,000 - 4,500 دولار شهريًا', 'apply' => 'https://example.com/apply/backend-remote',
			'ar' => array(
				'title' => 'مطور باك إند (عن بُعد)', 'company' => 'فريق أطلس',
				'intro' => 'يبحث فريق أطلس عن مطور باك إند لبناء خدمات API تخدم تطبيقات ويب وموبايل، ضمن فريق عمل موزع بالكامل عن بُعد.',
				'tasks' => array( 'تصميم وبناء واجهات API آمنة وسريعة.', 'كتابة اختبارات آلية للخدمات الحرجة.', 'تحسين أداء قواعد البيانات والاستعلامات.' ),
				'requirements' => array( 'خبرة 3 سنوات في PHP أو Node.js.', 'معرفة قوية بقواعد بيانات MySQL أو PostgreSQL.', 'إلمام بـ Docker وبيئات النشر السحابي.' ),
			),
			'en' => array(
				'title' => 'Backend Developer (Remote)', 'company' => 'Atlas Team',
				'intro' => 'Atlas Team is hiring a backend developer to build API services for web and mobile apps on a fully distributed team.',
				'tasks' => array( 'Design and build secure, fast API endpoints.', 'Write automated tests for critical services.', 'Optimise database performance and queries.' ),
				'requirements' => array( '3 years with PHP or Node.js.', 'Strong MySQL or PostgreSQL knowledge.', 'Comfortable with Docker and cloud deployment.' ),
			),
		),
		array(
			'slug' => 'ui-ux-designer-riyadh', 'category' => 'design-creative', 'location' => 'saudi-arabia', 'type' => 'full-time',
			'salary' => '11,000 – 15,000 SAR / month', 'salary_ar' => '11,000 - 15,000 ريال شهريًا', 'apply' => 'https://example.com/apply/ui-ux',
			'ar' => array(
				'title' => 'مصمم تجربة وواجهة مستخدم', 'company' => 'منصة رقمنة',
				'intro' => 'تحتاج منصة رقمنة إلى مصمم تجربة وواجهة مستخدم لتحسين رحلة المستخدم في تطبيقها الحكومي والخدمي، بالعمل مع فريق المنتج والتطوير.',
				'tasks' => array( 'إعداد مخططات رحلة المستخدم والنماذج الأولية.', 'بناء مكتبة مكونات متسقة في Figma.', 'إجراء اختبارات قابلية الاستخدام وتحليل النتائج.' ),
				'requirements' => array( 'خبرة 3 سنوات في تصميم المنتجات الرقمية.', 'إتقان Figma وAuto Layout.', 'فهم قوي لمبادئ الوصول والتصميم العربي RTL.' ),
			),
			'en' => array(
				'title' => 'UI/UX Designer', 'company' => 'Raqmana Platform',
				'intro' => 'Raqmana Platform needs a UI/UX designer to improve the user journey across its government and services app, working with product and engineering.',
				'tasks' => array( 'Map user journeys and build prototypes.', 'Maintain a consistent Figma component library.', 'Run usability tests and act on the findings.' ),
				'requirements' => array( '3 years designing digital products.', 'Strong Figma and Auto Layout skills.', 'Solid accessibility and Arabic RTL understanding.' ),
			),
		),
		array(
			'slug' => 'financial-analyst-dubai', 'category' => 'accounting-finance', 'location' => 'uae', 'type' => 'full-time',
			'salary' => '14,000 – 18,000 AED / month', 'salary_ar' => '14,000 - 18,000 درهم شهريًا', 'apply' => 'https://example.com/apply/financial-analyst',
			'ar' => array(
				'title' => 'محلل مالي', 'company' => 'مجموعة الخليج للاستثمار',
				'intro' => 'تبحث مجموعة الخليج للاستثمار عن محلل مالي لإعداد النماذج المالية والتقارير الشهرية ودعم قرارات الاستثمار قصيرة وطويلة الأجل.',
				'tasks' => array( 'بناء نماذج مالية وتوقعات للإيرادات والتكاليف.', 'إعداد تقارير الأداء الشهرية للإدارة.', 'تحليل الانحرافات وتقديم توصيات عملية.' ),
				'requirements' => array( 'بكالوريوس مالية أو محاسبة.', 'خبرة 3 سنوات في التحليل المالي.', 'إتقان Excel والمهارات المتقدمة في النمذجة.' ),
			),
			'en' => array(
				'title' => 'Financial Analyst', 'company' => 'Gulf Investment Group',
				'intro' => 'Gulf Investment Group is hiring a financial analyst to build models, prepare monthly reporting and support investment decisions.',
				'tasks' => array( 'Build financial models and revenue forecasts.', 'Prepare monthly performance reports for management.', 'Analyse variances and recommend actions.' ),
				'requirements' => array( 'Degree in finance or accounting.', '3 years of financial analysis experience.', 'Advanced Excel and modelling skills.' ),
			),
		),
		array(
			'slug' => 'social-media-specialist-cairo', 'category' => 'sales-marketing', 'location' => 'egypt', 'type' => 'full-time',
			'salary' => '9,000 – 13,000 EGP / month', 'salary_ar' => '9,000 - 13,000 جنيه شهريًا', 'apply' => 'https://example.com/apply/social-media',
			'ar' => array(
				'title' => 'أخصائي سوشيال ميديا', 'company' => 'وكالة صدى',
				'intro' => 'تطلب وكالة صدى أخصائي سوشيال ميديا لإدارة حسابات عملاء في قطاع التجزئة، وبناء خطة محتوى شهرية وتحليل الأداء.',
				'tasks' => array( 'إعداد خطة محتوى شهرية لكل عميل.', 'إدارة النشر والتفاعل اليومي على المنصات.', 'تحليل النتائج وإعداد تقارير شهرية.' ),
				'requirements' => array( 'خبرة سنتين في إدارة حسابات السوشيال ميديا.', 'كتابة عربية سليمة وأسلوب جذاب.', 'إلمام بأدوات التحليل والإعلانات المدفوعة.' ),
			),
			'en' => array(
				'title' => 'Social Media Specialist', 'company' => 'Sada Agency',
				'intro' => 'Sada Agency is hiring a social media specialist to run retail client accounts, build monthly content plans and report on performance.',
				'tasks' => array( 'Build a monthly content plan per client.', 'Manage daily publishing and community replies.', 'Analyse results and prepare monthly reports.' ),
				'requirements' => array( '2 years managing social accounts.', 'Excellent Arabic copywriting.', 'Familiar with analytics and paid ads.' ),
			),
		),
		array(
			'slug' => 'mechanical-engineer-doha', 'category' => 'engineering', 'location' => 'qatar', 'type' => 'full-time',
			'salary' => '12,000 – 16,000 QAR / month', 'salary_ar' => '12,000 - 16,000 ريال قطري', 'apply' => 'https://example.com/apply/mechanical-engineer',
			'ar' => array(
				'title' => 'مهندس ميكانيكا', 'company' => 'شركة الدوحة للمقاولات',
				'intro' => 'تحتاج شركة الدوحة للمقاولات مهندس ميكانيكا لمتابعة أنظمة التكييف والسباكة في مشاريع تجارية قيد التنفيذ.',
				'tasks' => array( 'مراجعة تصاميم الأنظمة الميكانيكية والكميات.', 'الإشراف على التركيب والتشغيل التجريبي.', 'إعداد تقارير الجودة والسلامة.' ),
				'requirements' => array( 'بكالوريوس هندسة ميكانيكية.', 'خبرة 5 سنوات في مشاريع المباني.', 'إتقان AutoCAD وقراءة المخططات التنفيذية.' ),
			),
			'en' => array(
				'title' => 'Mechanical Engineer', 'company' => 'Doha Contracting',
				'intro' => 'Doha Contracting needs a mechanical engineer to oversee HVAC and plumbing systems on active commercial projects.',
				'tasks' => array( 'Review mechanical designs and quantities.', 'Supervise installation and commissioning.', 'Prepare quality and safety reports.' ),
				'requirements' => array( 'Bachelor’s degree in mechanical engineering.', '5 years on building projects.', 'AutoCAD and construction drawing proficiency.' ),
			),
		),
		array(
			'slug' => 'english-teacher-riyadh', 'category' => 'education-training', 'location' => 'saudi-arabia', 'type' => 'part-time',
			'salary' => '90 – 130 SAR / hour', 'salary_ar' => '90 - 130 ريال للساعة', 'apply' => 'https://example.com/apply/english-teacher',
			'ar' => array(
				'title' => 'مدرس لغة إنجليزية', 'company' => 'مركز المسار للتدريب',
				'intro' => 'يبحث مركز المسار للتدريب عن مدرس لغة إنجليزية بدوام جزئي لتدريس دورات محادثة واختبارات دولية لطلاب من مختلف الأعمار.',
				'tasks' => array( 'تدريس دورات محادثة بمستويات مختلفة.', 'إعداد خطط دروس وأنشطة تفاعلية.', 'تقييم تقدم الطلاب وتقديم ملاحظات.' ),
				'requirements' => array( 'إجادة إنجليزية على مستوى متقدم.', 'خبرة سنة في التدريس.', 'شهادة TEFL أو TESOL ميزة إضافية.' ),
			),
			'en' => array(
				'title' => 'English Teacher', 'company' => 'Al Masar Training Centre',
				'intro' => 'Al Masar Training Centre is hiring a part-time English teacher for conversation and exam preparation courses across age groups.',
				'tasks' => array( 'Teach conversation courses at mixed levels.', 'Prepare lesson plans and interactive activities.', 'Assess progress and give feedback.' ),
				'requirements' => array( 'Advanced English proficiency.', '1 year of teaching experience.', 'TEFL or TESOL certification is a plus.' ),
			),
		),
		array(
			'slug' => 'customer-support-remote', 'category' => 'remote-work', 'location' => 'remote', 'type' => 'full-time',
			'salary' => '$1,200 – $1,700 / month', 'salary_ar' => '1,200 - 1,700 دولار شهريًا', 'apply' => 'https://example.com/apply/support-remote',
			'ar' => array(
				'title' => 'موظف دعم عملاء (عن بُعد)', 'company' => 'ساعدني',
				'intro' => 'تبحث منصة ساعدني عن موظفي دعم عملاء للرد على استفسارات المستخدمين بالعربية عبر المحادثة والبريد، بنظام فترات مرنة.',
				'tasks' => array( 'الرد على استفسارات العملاء خلال وقت الاستجابة المستهدف.', 'توثيق المشكلات المتكررة في قاعدة المعرفة.', 'تصعيد الحالات التقنية للفريق المختص.' ),
				'requirements' => array( 'كتابة عربية وإنجليزية سليمة.', 'سرعة بالطباعة واستخدام أدوات الدعم.', 'اتصال إنترنت ثابت ومكان عمل هادئ.' ),
			),
			'en' => array(
				'title' => 'Customer Support Agent (Remote)', 'company' => 'Saadni',
				'intro' => 'Saadni is hiring remote support agents to help users in Arabic over chat and email, with flexible shifts.',
				'tasks' => array( 'Answer customer questions within the response target.', 'Document recurring issues in the knowledge base.', 'Escalate technical cases to the right team.' ),
				'requirements' => array( 'Strong Arabic and English writing.', 'Fast typing and support tool familiarity.', 'Reliable internet and a quiet workspace.' ),
			),
		),
		array(
			'slug' => 'pharmacist-amman', 'category' => 'healthcare', 'location' => 'jordan', 'type' => 'full-time',
			'salary' => '700 – 900 JOD / month', 'salary_ar' => '700 - 900 دينار شهريًا', 'apply' => 'https://example.com/apply/pharmacist',
			'ar' => array(
				'title' => 'صيدلي', 'company' => 'صيدلية النخبة',
				'intro' => 'تحتاج صيدلية النخبة في عمّان إلى صيدلي مرخّص للعمل في الفترتين الصباحية والمسائية، مع مسؤولية صرف الأدوية ومتابعة المخزون.',
				'tasks' => array( 'صرف الأدوية وشرح الجرعات للمرضى.', 'متابعة المخزون وتواريخ الانتهاء.', 'تقديم المشورة الدوائية الأساسية.' ),
				'requirements' => array( 'بكالوريوس صيدلة وترخيص ساري.', 'خبرة سنة في العمل الصيدلي.', 'مهارات تواصل جيدة مع الجمهور.' ),
			),
			'en' => array(
				'title' => 'Pharmacist', 'company' => 'Elite Pharmacy',
				'intro' => 'Elite Pharmacy in Amman needs a licensed pharmacist for morning and evening shifts, responsible for dispensing and stock control.',
				'tasks' => array( 'Dispense medication and explain dosage.', 'Track stock levels and expiry dates.', 'Offer basic pharmaceutical advice.' ),
				'requirements' => array( 'Pharmacy degree and valid licence.', '1 year of pharmacy experience.', 'Strong customer communication.' ),
			),
		),
		array(
			'slug' => 'project-manager-kuwait', 'category' => 'admin-secretarial', 'location' => 'kuwait', 'type' => 'full-time',
			'salary' => '1,300 – 1,700 KWD / month', 'salary_ar' => '1,300 - 1,700 دينار شهريًا', 'apply' => 'https://example.com/apply/project-manager',
			'ar' => array(
				'title' => 'مدير مشروع', 'company' => 'شركة البناء المتحدة',
				'intro' => 'تبحث شركة البناء المتحدة عن مدير مشروع لقيادة تسليم مشروع تجاري متعدد الأطراف، مع مسؤولية الجدول الزمني والميزانية والتنسيق بين الفرق.',
				'tasks' => array( 'إعداد خطة المشروع ومتابعة المراحل.', 'إدارة الميزانية والموردين والعقود.', 'تنسيق الاجتماعات وتقارير التقدم للإدارة.' ),
				'requirements' => array( 'خبرة 5 سنوات في إدارة المشاريع.', 'معرفة بأدوات التخطيط مثل MS Project.', 'مهارات قيادة وتفاوض قوية.' ),
			),
			'en' => array(
				'title' => 'Project Manager', 'company' => 'United Construction',
				'intro' => 'United Construction is hiring a project manager to lead a multi-party commercial delivery, owning schedule, budget and coordination.',
				'tasks' => array( 'Build the project plan and track milestones.', 'Manage budget, vendors and contracts.', 'Run meetings and report progress to management.' ),
				'requirements' => array( '5 years of project management experience.', 'Planning tools such as MS Project.', 'Strong leadership and negotiation skills.' ),
			),
		),
		array(
			'slug' => 'data-engineer-remote', 'category' => 'it-software', 'location' => 'remote', 'type' => 'full-time',
			'salary' => '$3,500 – $5,000 / month', 'salary_ar' => '3,500 - 5,000 دولار شهريًا', 'apply' => 'https://example.com/apply/data-engineer',
			'ar' => array(
				'title' => 'مهندس بيانات (عن بُعد)', 'company' => 'بيانات بلس',
				'intro' => 'تبحث بيانات بلس عن مهندس بيانات لبناء خطوط تدفق بيانات موثوقة تغذي لوحات التحليلات وتقارير العملاء.',
				'tasks' => array( 'بناء وصيانة خطوط ETL/ELT.', 'تحسين تكلفة وسرعة الاستعلامات.', 'ضمان جودة البيانات ومراقبة الأعطال.' ),
				'requirements' => array( 'خبرة 3 سنوات في هندسة البيانات.', 'إتقان SQL وPython وأدوات مثل dbt.', 'خبرة مع مستودعات بيانات سحابية.' ),
			),
			'en' => array(
				'title' => 'Data Engineer (Remote)', 'company' => 'DataPlus',
				'intro' => 'DataPlus is hiring a data engineer to build reliable pipelines that power analytics dashboards and client reporting.',
				'tasks' => array( 'Build and maintain ETL/ELT pipelines.', 'Improve query cost and performance.', 'Guarantee data quality and monitor failures.' ),
				'requirements' => array( '3 years of data engineering experience.', 'Strong SQL and Python, plus tools like dbt.', 'Experience with cloud data warehouses.' ),
			),
		),
		array(
			'slug' => 'motion-designer-tunis', 'category' => 'design-creative', 'location' => 'tunisia', 'type' => 'freelance',
			'salary' => '1,800 – 2,600 TND / month', 'salary_ar' => '1,800 - 2,600 دينار شهريًا', 'apply' => 'https://example.com/apply/motion-designer',
			'ar' => array(
				'title' => 'مصمم موشن جرافيك', 'company' => 'استوديو نُقطة',
				'intro' => 'يبحث استوديو نُقطة في تونس عن مصمم موشن جرافيك للعمل بنظام العمل الحر على إعلانات قصيرة وفيديوهات شرح لمنتجات رقمية.',
				'tasks' => array( 'تحريك المشاهد والشعارات وفق دليل الهوية.', 'إعداد نسخ متعددة لمقاسات المنصات.', 'التنسيق مع كاتب النص والصوت.' ),
				'requirements' => array( 'إتقان After Effects وIllustrator.', 'ملف أعمال يضم أعمال موشن حديثة.', 'الالتزام بمواعيد التسليم والمراجعات.' ),
			),
			'en' => array(
				'title' => 'Motion Graphics Designer', 'company' => 'Nokta Studio',
				'intro' => 'Nokta Studio in Tunis is hiring a freelance motion designer for short ads and explainer videos for digital products.',
				'tasks' => array( 'Animate scenes and logos within brand guidelines.', 'Export multiple aspect ratios per platform.', 'Coordinate with the copywriter and voice talent.' ),
				'requirements' => array( 'Strong After Effects and Illustrator skills.', 'A portfolio of recent motion work.', 'Reliable with deadlines and revisions.' ),
			),
		),
		array(
			'slug' => 'accounting-intern-bahrain', 'category' => 'accounting-finance', 'location' => 'bahrain', 'type' => 'internship',
			'salary' => '250 BHD / month stipend', 'salary_ar' => 'مكافأة شهرية 250 دينار', 'apply' => 'https://example.com/apply/accounting-intern',
			'ar' => array(
				'title' => 'متدرب محاسبة', 'company' => 'مكتب المنامة للمحاسبة',
				'intro' => 'يفتح مكتب المنامة للمحاسبة برنامج تدريب لمدة 3 أشهر في المحاسبة والمراجعة، بإشراف محاسبين معتمدين.',
				'tasks' => array( 'مساعدة الفريق في ترحيل القيود.', 'تنظيم المستندات والفواتير.', 'المشاركة في إعداد كشوف المطابقات.' ),
				'requirements' => array( 'طالب أو حديث التخرج في المحاسبة.', 'إجادة Excel وأساسيات المحاسبة.', 'دقة عالية والتزام بالمواعيد.' ),
			),
			'en' => array(
				'title' => 'Accounting Intern', 'company' => 'Manama Accounting Office',
				'intro' => 'Manama Accounting Office runs a three-month accounting and audit internship supervised by certified accountants.',
				'tasks' => array( 'Help the team post journal entries.', 'Organise documents and invoices.', 'Take part in reconciliation preparation.' ),
				'requirements' => array( 'Accounting student or recent graduate.', 'Excel and accounting fundamentals.', 'High accuracy and punctuality.' ),
			),
		),
	);
}
