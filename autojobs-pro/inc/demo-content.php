<?php
/**
 * Extended demo content: professional articles, editorial pages, blog page,
 * menus and a cookie notice. Loaded on activation so a fresh install already
 * looks like a complete, AdSense-ready publication.
 *
 * @package AutoJobs_Pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extra demo articles (bilingual, with in-article imagery).
 *
 * Placeholders: {{THEME}} is replaced with the theme URI at import time.
 *
 * @return array<int,array<string,mixed>>
 */
function autojobs_demo_posts_extra() {
	return array(
		array(
			'slug'     => 'salary-negotiation',
			'image'    => 'salary.jpg',
			'category' => array( 'salary', 'career-growth' ),
			'ar'       => array(
				'title'   => 'التفاوض على الراتب: كيف تحصل على عرض عادل دون أن تخسر الوظيفة',
				'excerpt' => 'التفاوض مهارة تُتعلَّم. خطوات عملية لتحديد نطاقك السعري، وطرح الرقم في الوقت المناسب، والوصول إلى اتفاق يحترم خبرتك.',
				'content' => '<p>كثير من المرشحين يقبلون أول عرض خوفًا من خسارة الوظيفة، ثم يكتشفون أن زملاءهم في الدور نفسه يتقاضون أكثر. التفاوض ليس مواجهة، بل محادثة مهنية عن القيمة التي ستضيفها.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/salary.jpg" alt="جلسة عمل لمراجعة عرض وظيفي" loading="lazy"><figcaption>جهّز أرقامك قبل الجلسة، واكتب ما تريد طلبه بوضوح.</figcaption></figure>
<h2>1. اعرف نطاق السوق قبل أي رقم</h2>
<p>ابحث في إعلانات مشابهة لمسمى وظيفتك ومدينتك ومستوى خبرتك، واجمع خمسة إلى عشرة نماذج. استخدم المتوسط كمرجع، وليس الرقم الأعلى. تذكّر أن الراتب وحده لا يحكي القصة: البدلات والتأمين والإجازات والعمل المرن جزء من القيمة.</p>
<h2>2. لا تكن أول من يذكر رقمًا</h2>
<p>إذا سُئلت عن توقعاتك مبكرًا، أجب بنطاق واسع مبني على السوق: «بالنظر إلى خبرتي في إدارة المشاريع الرقمية، النطاق المتوقع لهذا الدور في السوق بين X وY». هذا يفتح الحوار دون أن يقفل الرقم.</p>
<h2>3. استخدم عرضًا منافسًا بذكاء</h2>
<p>إذا كان لديك عرض آخر، اذكره بصدق ودون مبالغة، وركّز على ما يجعلك مناسبًا: «لدي عرض آخر، لكنني مهتم بهذا الدور أكثر لأن فريقكم يعمل على منتجات أتابعها». الصدق يبني الثقة، والمبالغة تُكتشف سريعًا.</p>
<h2>4. فكّر في الحزمة الكاملة</h2>
<p>إذا كان سقف الراتب ثابتًا، فاوض على أيام العمل عن بُعد، أو ميزانية تدريب، أو بدل مواصلات، أو مراجعة الراتب بعد ستة أشهر. هذه بنود كثيرًا ما تكون مرنة أكثر من الراتب الأساسي.</p>
<h2>5. صغ الاتفاق كتابيًا</h2>
<p>بعد الاتفاق الشفهي، اطلب ملخصًا مكتوبًا يتضمن الراتب والبدلات وتاريخ المباشرة. هذه الخطوة تحمي الطرفين وتمنع سوء الفهم لاحقًا.</p>
<p>وأخيرًا: من الطبيعي أن تشعر بالتوتر. حضّر جملتك الافتتاحية، وتمرّن بصوت مسموع، وادخل الجلسة كخبير في قيمتك لا كطالب خدمة.</p>',
			),
			'en'       => array(
				'title'   => 'Salary Negotiation: Get a Fair Offer Without Losing the Job',
				'excerpt' => 'Negotiation is a learnable skill. Practical steps to research your range, time your number and reach an agreement that respects your experience.',
				'content' => '<p>Many candidates accept the first offer to avoid losing the role, then discover that peers in the same position earn more. Negotiation is not a confrontation — it is a professional conversation about the value you bring.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/salary.jpg" alt="Reviewing a job offer during a meeting" loading="lazy"><figcaption>Prepare your numbers before the call and write down what you plan to ask for.</figcaption></figure>
<h2>1. Research the market range first</h2>
<p>Collect five to ten recent listings for the same title, city and seniority. Use the middle of the range as your reference, not the highest number. Remember that salary alone is not the whole package: allowances, insurance, leave and flexible work all count.</p>
<h2>2. Avoid naming a number first</h2>
<p>If asked early, answer with a market-based range: “Based on my experience delivering digital projects, the expected range for this role in the market is X to Y.” This keeps the conversation open without anchoring low.</p>
<h2>3. Use a competing offer honestly</h2>
<p>If you have another offer, mention it truthfully and explain your preference: “I have another offer, but I am more interested in this role because your team builds products I follow.” Honesty builds trust; exaggeration is quickly detected.</p>
<h2>4. Negotiate the whole package</h2>
<p>If the base salary is capped, discuss remote days, a training budget, transport allowance or a six-month salary review. These terms are often more flexible than the base figure.</p>
<h2>5. Put the agreement in writing</h2>
<p>After the verbal agreement, ask for a written summary covering salary, allowances and start date. It protects both sides and prevents misunderstandings later.</p>
<p>Finally, feeling nervous is normal. Prepare your opening sentence, practise it out loud, and walk in as an expert in your value rather than as someone asking for a favour.</p>',
			),
		),
		array(
			'slug'     => 'linkedin-profile-guide',
			'image'    => 'linkedin.jpg',
			'category' => array( 'linkedin', 'job-search' ),
			'ar'       => array(
				'title'   => 'ملف LinkedIn احترافي: 7 تعديلات تجذب مسؤولي التوظيف',
				'excerpt' => 'ملفك على LinkedIn هو سيرتك الحية. تعديلات واضحة في الصورة والعنوان والملخص ترفع ظهورك أمام الباحثين عن مرشحين في مجالك.',
				'content' => '<p>أصبح LinkedIn أول مكان يبحث فيه مسؤولو التوظيف قبل نشر الوظيفة أحيانًا. وجود ملف واضح ومحدّث قد يضعك في القائمة قبل أن تتقدم رسميًا.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/linkedin.jpg" alt="ترتيب ملف مهني على الحاسوب" loading="lazy"><figcaption>خصّص 30 دقيقة أسبوعيًا لتحسين ملفك وتحديث إنجازاتك.</figcaption></figure>
<h2>1. صورة واضحة وحديثة</h2>
<p>خلفية بسيطة، إضاءة جيدة، وملابس مناسبة لمجالك. الصورة الشخصية ليست صورة عائلية ولا شعارًا.</p>
<h2>2. عنوان مهني لا مسمى فقط</h2>
<p>بدل «مهندس برمجيات»، اكتب «مهندس Backend | Laravel وMySQL | بناء APIs عالية الأداء». هذا العنوان يظهر في نتائج البحث.</p>
<h2>3. ملخص في أربعة أسطر</h2>
<p>ابدأ بخبرتك، ثم تخصصك، ثم إنجاز قياسي، ثم ما تبحث عنه الآن. لا تكتب سيرتك كاملة في الملخص.</p>
<h2>4. إنجازات قابلة للقياس</h2>
<p>لكل دور، اذكر نتيجتين أو ثلاثًا: «خفّضت زمن تحميل الصفحة 42%» أفضل من «مسؤول عن الأداء».</p>
<h2>5. كلمات مفتاحية في المهارات</h2>
<p>أضف المهارات بالأسماء التي يستخدمها أصحاب العمل، ورتّب أهم ثلاث مهارات في الأعلى.</p>
<h2>6. تفاعل أسبوعيًا</h2>
<p>علّق تعليقًا مفيدًا على منشورات مجالك، وشارك ما تتعلمه. الظهور المنتظم يبني سمعة مهنية أسرع من التقديم الصامت.</p>
<h2>7. اضبط إعدادات البحث</h2>
<p>فعّل «Open to work» باختيار المسميات والمدن المناسبة، وأضف رابط أعمالك أو GitHub. راجع الخصوصية حتى يعثر عليك المسؤولون خارج شركتك.</p>
<p>الملف الجيد ليس مبالغة، بل توثيق دقيق لما تفعله فعلًا.</p>',
			),
			'en'       => array(
				'title'   => 'A Professional LinkedIn Profile: 7 Changes Recruiters Notice',
				'excerpt' => 'Your LinkedIn profile is a living CV. Clear improvements to your photo, headline and summary increase how often recruiters find you.',
				'content' => '<p>LinkedIn is often the first place recruiters search, sometimes before a role is even advertised. A clear, current profile can put you on the shortlist before you apply.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/linkedin.jpg" alt="Organising a professional profile on a laptop" loading="lazy"><figcaption>Spend 30 minutes a week improving your profile and adding recent achievements.</figcaption></figure>
<h2>1. Use a clear, recent photo</h2>
<p>A simple background, good light and attire that fits your industry. It is a headshot, not a family photo or a logo.</p>
<h2>2. Write a headline, not just a title</h2>
<p>Instead of “Software Engineer”, write “Backend Engineer | Laravel &amp; MySQL | High-performance APIs”. That headline appears in search results.</p>
<h2>3. Keep the summary to four lines</h2>
<p>Lead with your experience, then your specialism, one measurable achievement, and what you are looking for now. Do not paste your whole CV.</p>
<h2>4. Show measurable achievements</h2>
<p>For each role, list two or three outcomes: “cut page load time by 42%” beats “responsible for performance”.</p>
<h2>5. Add keywords to your skills</h2>
<p>Use the skill names employers search for, and pin the three most relevant to the top of your profile.</p>
<h2>6. Engage every week</h2>
<p>Leave one useful comment on industry posts and share what you are learning. Consistent visibility builds reputation faster than silent applications.</p>
<h2>7. Set your job-search preferences</h2>
<p>Turn on “Open to work” with the right titles and locations, and link your portfolio or GitHub. Review privacy so recruiters outside your company can reach you.</p>
<p>A strong profile is not exaggeration — it is an accurate record of what you actually do.</p>',
			),
		),
		array(
			'slug'     => 'cover-letter-guide',
			'image'    => 'cover-letter.jpg',
			'category' => array( 'cv-writing', 'job-search' ),
			'ar'       => array(
				'title'   => 'خطاب التقديم في خمس فقرات: قالب عملي مع أمثلة',
				'excerpt' => 'خطاب التقديم لا يعيد سيرتك الذاتية، بل يشرح لماذا أنت مناسب لهذه الوظيفة تحديدًا. بنية من خمس فقرات تكتبها في 20 دقيقة.',
				'content' => '<p>كثير من أصحاب العمل لا يقرؤون خطاب التقديم كاملًا، لكنهم يلاحظون بسرعة إن كان عامًا أو مخصصًا. الهدف ليس الإطالة، بل إثبات أنك قرأت الإعلان وفهمت الدور.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/cover-letter.jpg" alt="كتابة خطاب تقديم على الحاسوب" loading="lazy"><figcaption>خطاب قصير ومخصص يتفوق على نص طويل ومنسوخ.</figcaption></figure>
<h2>الفقرة 1: الوظيفة والمصدر</h2>
<p>«أتقدم لوظيفة [المسمى] المعلنة على [الموقع]، وأتابع شركتكم منذ [سبب حقيقي]». جملة واحدة تحدد السياق.</p>
<h2>الفقرة 2: أقوى إنجاز مرتبط بالدور</h2>
<p>اختر إنجازًا واحدًا يشبه ما تطلبه الوظيفة، واذكر الرقم والأثر: «قدت فريقًا من خمسة أشخاص وأطلقنا متجرًا إلكترونيًا حقق 30% نموًا في المبيعات خلال ستة أشهر».</p>
<h2>الفقرة 3: لماذا هذه الشركة</h2>
<p>اذكر منتجًا أو قيمة أو مشروعًا محددًا، واربطه بخبرتك. تجنّب عبارات مثل «شركة رائدة في السوق» فهي لا تقول شيئًا.</p>
<h2>الفقرة 4: ما ستضيفه في أول 90 يومًا</h2>
<p>اقترح مساهمة واقعية: تحسين عملية، توثيق نظام، أو إطلاق نسخة تجريبية. هذا يظهر فهمك للدور.</p>
<h2>الفقرة 5: خاتمة قصيرة</h2>
<p>«أرفقت سيرتي الذاتية، ويسعدني مناقشة كيف يمكنني دعم فريقكم. شكرًا لوقتكم». ثم اسمك وبيانات التواصل.</p>
<h2>أخطاء شائعة</h2>
<ul><li>نسيان اسم الشركة أو المسمى الوظيفي.</li><li>تكرار السيرة الذاتية فقرة بفقرة.</li><li>الإطالة إلى أكثر من صفحة واحدة.</li><li>إرسال نفس النص لكل الوظائف.</li></ul>
<p>اكتب الخطاب في 20 دقيقة، ثم راجعه صباحًا بعين جديدة قبل الإرسال.</p>',
			),
			'en'       => array(
				'title'   => 'A Five-Paragraph Cover Letter: Practical Template With Examples',
				'excerpt' => 'A cover letter should not repeat your CV — it explains why you fit this specific role. A five-paragraph structure you can write in 20 minutes.',
				'content' => '<p>Hiring managers may not read every cover letter in full, but they notice immediately whether it is generic or tailored. The goal is not length; it is proof that you read the advert and understood the role.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/cover-letter.jpg" alt="Writing a cover letter on a laptop" loading="lazy"><figcaption>A short, tailored letter beats a long, copied one.</figcaption></figure>
<h2>Paragraph 1: The role and where you found it</h2>
<p>“I am applying for the [title] role advertised on [site], and I have followed your company since [a genuine reason].” One sentence sets the context.</p>
<h2>Paragraph 2: Your strongest relevant achievement</h2>
<p>Pick one result that mirrors what the job needs, with a number and an outcome: “I led a team of five to launch an online store that grew sales by 30% in six months.”</p>
<h2>Paragraph 3: Why this company</h2>
<p>Name a specific product, value or project and connect it to your experience. Avoid “a market leader” — it says nothing.</p>
<h2>Paragraph 4: What you will contribute in the first 90 days</h2>
<p>Suggest a realistic contribution: improving a process, documenting a system or shipping a pilot. It shows you understand the work.</p>
<h2>Paragraph 5: A short close</h2>
<p>“I have attached my CV and would welcome the chance to discuss how I can support your team. Thank you for your time.” Then your name and contact details.</p>
<h2>Common mistakes</h2>
<ul><li>Forgetting the company name or job title.</li><li>Repeating the CV paragraph by paragraph.</li><li>Running beyond one page.</li><li>Sending the same text to every role.</li></ul>
<p>Draft it in 20 minutes, then review it the next morning with fresh eyes before sending.</p>',
			),
		),
		array(
			'slug'     => 'first-job-90-days',
			'image'    => 'first-job.jpg',
			'category' => array( 'career-growth', 'job-search' ),
			'ar'       => array(
				'title'   => 'من التخرج إلى أول وظيفة: خطة عملية في 90 يومًا',
				'excerpt' => 'لا تنتظر أن يأتيك العرض. خطة أسبوعية واضحة لبناء ملف أعمال، وتوسيع شبكتك، والتقديم بذكاء خلال ثلاثة أشهر.',
				'content' => '<p>البحث عن أول وظيفة بعد التخرج يبدو مرهقًا لأنك تفعل كل شيء في وقت واحد: تتعلم، تبحث، وتقدّم. تقسيم الرحلة إلى مراحل واضحة يجعلها قابلة للتنفيذ.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/first-job.jpg" alt="خريج يخطط لمساره المهني" loading="lazy"><figcaption>خطة مكتوبة لأسبوعك تحوّل القلق إلى خطوات صغيرة.</figcaption></figure>
<h2>الأسبوعان 1-2: حدد اتجاهك</h2>
<p>اختر وظيفتين أو ثلاثًا واقعيتين لمهاراتك، واكتب لكل واحدة قائمة بالمتطلبات المتكررة. هذه القائمة هي منهجك الدراسي.</p>
<h2>الأسبوعان 3-4: ابنِ دليلًا ملموسًا</h2>
<p>مشروعان صغيران أفضل من عشرة دروس. أنشئ موقعًا بسيطًا، أو حلّل بيانات عامة، أو صمّم حملة افتراضية، ووثّق النتيجة في صفحة واحدة.</p>
<h2>الأسبوعان 5-6: جهّز أدواتك</h2>
<p>حدّث السيرة الذاتية بصيغة ATS، واكتب خطاب تقديم أساسيًا، ورتّب ملف LinkedIn، واطلب من شخصين مراجعة النصوص.</p>
<h2>الأسبوعان 7-8: وسّع الشبكة</h2>
<p>تواصل مع خمسة أشخاص يعملون في مجالك أسبوعيًا برسالة قصيرة ومحددة. لا تطلب وظيفة، بل اطلب نصيحة أو معلومة عن المسار.</p>
<h2>الأسبوعان 9-10: قدّم بذكاء</h2>
<p>خصّص 10 إلى 15 تقديمًا أسبوعيًا في وظائف تناسب مهاراتك فعلًا. سجّل كل تقديم في جدول: التاريخ، الشركة، حالة الطلب، ومتابعة بعد أسبوع.</p>
<h2>الأسبوعان 11-12: راجع وعدّل</h2>
<p>إذا لم تصلك مقابلات، فالمشكلة غالبًا في السيرة أو اختيار الوظائف، لا في قيمتك. اطلب ملاحظات، وعدّل، وكرّر.</p>
<p>تذكّر: أول وظيفة ليست نهاية الطريق، بل نقطة انطلاق لتعلم أسرع مما كنت تتوقع.</p>',
			),
			'en'       => array(
				'title'   => 'From Graduation to First Job: A Practical 90-Day Plan',
				'excerpt' => 'Do not wait for an offer to arrive. A clear week-by-week plan to build a portfolio, grow your network and apply smartly in three months.',
				'content' => '<p>Searching for a first job after graduation feels exhausting because you are doing everything at once: learning, searching and applying. Breaking the journey into clear phases makes it manageable.</p>
<figure class="wp-block-image"><img src="{{THEME}}/assets/images/articles/first-job.jpg" alt="A graduate planning a career path" loading="lazy"><figcaption>A written weekly plan turns anxiety into small steps.</figcaption></figure>
<h2>Weeks 1–2: Choose a direction</h2>
<p>Pick two or three realistic roles that match your skills and list the requirements that repeat across adverts. That list becomes your study plan.</p>
<h2>Weeks 3–4: Build tangible proof</h2>
<p>Two small projects beat ten courses. Build a simple website, analyse a public dataset or design a mock campaign, and document the result on one page.</p>
<h2>Weeks 5–6: Prepare your tools</h2>
<p>Update your CV for ATS, draft a base cover letter, tidy your LinkedIn profile, and ask two people to review the wording.</p>
<h2>Weeks 7–8: Expand your network</h2>
<p>Reach out to five people in your field each week with a short, specific message. Do not ask for a job — ask for advice or insight into their path.</p>
<h2>Weeks 9–10: Apply strategically</h2>
<p>Send 10 to 15 tailored applications a week to roles that genuinely match your skills. Track every application in a sheet: date, company, status, and a follow-up after a week.</p>
<h2>Weeks 11–12: Review and adjust</h2>
<p>If interviews are not coming, the issue is usually the CV or the role selection, not your worth. Ask for feedback, adjust and repeat.</p>
<p>Remember: your first job is not the end of the road. It is the starting point for learning faster than you expected.</p>',
			),
		),
	);
}

/**
 * Additional legal / editorial pages (bilingual).
 *
 * @param string $site  Site name.
 * @param string $email Contact email.
 * @return array<int,array<string,string>>
 */
function autojobs_legal_pages_extra( $site, $email ) {
	$cookies_ar = <<<HTML
<p>تستخدم منصة <strong>{$site}</strong> ملفات تعريف الارتباط (Cookies) وتقنيات مشابهة لتشغيل الموقع بشكل صحيح، وتذكّر تفضيلاتك، وقياس أداء الصفحات، ودعم الإعلانات المخصّصة.</p>
<h2>ما هي ملفات تعريف الارتباط؟</h2>
<p>هي ملفات نصية صغيرة تُخزَّن في متصفحك عند زيارة موقع. لا تحتوي على فيروسات ولا يمكنها تشغيل برامج، وتُستخدم غالبًا لتذكّر إعداداتك أو لتمييز زيارتك عن غيرها.</p>
<h2>الأنواع التي نستخدمها</h2>
<ul>
<li><strong>ضرورية:</strong> تحفظ اللغة المختارة (AR/EN)، والوضع الليلي، وحالة الجلسة، ولا يمكن تعطيلها دون التأثير على عمل الموقع.</li>
<li><strong>تفضيلات:</strong> تتذكّر اختياراتك في البحث والتصنيفات لتجربة أكثر سلاسة.</li>
<li><strong>تحليلات:</strong> تُستخدم بشكل مجمّع لمعرفة الصفحات الأكثر زيارة وأوقات التحميل، دون تحديد هويتك الشخصية.</li>
<li><strong>إعلانات:</strong> قد تُضبط عبر Google AdSense أو شبكات أخرى لعرض إعلانات مناسبة وقياس فعاليتها.</li>
</ul>
<h2>ملفات Google الإعلانية</h2>
<p>قد تستخدم جوجل ملف تعريف ارتباط DoubleClick DART لعرض إعلانات مبنية على زياراتك السابقة لهذا الموقع أو مواقع أخرى. يمكنك معرفة التفاصيل من <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">سياسة إعلانات جوجل</a>، وتعطيل الإعلانات المخصّصة من <a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">إعدادات إعلانات جوجل</a>.</p>
<h2>روابط Google الرسمية</h2>
<ul>
<li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener nofollow">سياسة خصوصية Google</a>.</li>
<li><a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener nofollow">سياسة ملفات تعريف الارتباط لدى Google</a>.</li>
<li><a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener nofollow">كيف تستخدم Google المعلومات من المواقع التي تستخدم خدماتها</a>.</li>
<li><a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">إعدادات إعلانات Google</a>.</li>
<li><a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener nofollow">أداة اختيارات الإعلانات (DAA)</a>.</li>
</ul>
<h2>كيف تتحكم فيها؟</h2>
<p>يمكنك حذف ملفات تعريف الارتباط أو حظرها من إعدادات متصفحك (Chrome وFirefox وSafari وEdge). يمكنك أيضًا استخدام وضع التصفح الخاص. لاحظ أن حظر الملفات الضرورية قد يمنع حفظ اللغة أو بعض التفضيلات.</p>
<h2>الموافقة والتحديثات</h2>
<p>باستخدامك الموقع فإنك توافق على استخدام هذه الملفات كما هو موضح هنا. قد نحدّث هذه السياسة عند إضافة خدمات جديدة، وسيظهر تاريخ التحديث أدناه.</p>
<p>لأي استفسار بخصوص الخصوصية أو الكوكيز راسلنا على <strong>{$email}</strong> أو عبر <a href="/contact-us/">صفحة الاتصال</a>.</p>
<p><em>آخر تحديث: 2026.</em></p>
HTML;

	$cookies_en = <<<HTML
<p><strong>{$site}</strong> uses cookies and similar technologies to run the site correctly, remember your preferences, measure page performance and support personalised advertising.</p>
<h2>What are cookies?</h2>
<p>Cookies are small text files stored in your browser when you visit a website. They do not contain viruses and cannot run programs; they are normally used to remember settings or distinguish your visit from others.</p>
<h2>The types we use</h2>
<ul>
<li><strong>Essential:</strong> remember your language choice (AR/EN), dark mode and session state. The site may not work correctly without them.</li>
<li><strong>Preferences:</strong> remember your search and category choices for a smoother experience.</li>
<li><strong>Analytics:</strong> used in aggregate to understand which pages are most visited and how quickly they load, without identifying you personally.</li>
<li><strong>Advertising:</strong> may be set by Google AdSense or other networks to show relevant ads and measure their performance.</li>
</ul>
<h2>Google advertising cookies</h2>
<p>Google may use the DoubleClick DART cookie to serve ads based on your visits to this site and other websites. Read <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener nofollow">Google’s advertising policies</a>, and opt out of personalised ads in <a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">Google Ad Settings</a>.</p>
<h2>Official Google links</h2>
<ul>
<li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener nofollow">Google Privacy Policy</a>.</li>
<li><a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener nofollow">Google cookie policy</a>.</li>
<li><a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener nofollow">How Google uses information from sites that use its services</a>.</li>
<li><a href="https://adssettings.google.com" target="_blank" rel="noopener nofollow">Google Ad Settings</a>.</li>
<li><a href="https://www.aboutads.info/choices/" target="_blank" rel="noopener nofollow">Digital Advertising Alliance choices</a>.</li>
</ul>
<h2>How to control them</h2>
<p>You can delete or block cookies in your browser settings (Chrome, Firefox, Safari, Edge) or use a private window. Note that blocking essential cookies may prevent the site from remembering your language or preferences.</p>
<h2>Consent and updates</h2>
<p>By using the site you agree to the use of these cookies as described here. We may update this policy when we add new services; the update date will appear below.</p>
<p>For any privacy or cookie question, email <strong>{$email}</strong> or use the <a href="/contact-us-en/">contact page</a>.</p>
<p><em>Last updated: 2026.</em></p>
HTML;

	$editorial_ar = <<<HTML
<p>نلتزم في <strong>{$site}</strong> بتقديم محتوى مهني دقيق ومفيد للباحثين عن عمل، ونوضح هنا كيف نختار المحتوى ونراجعه ونصححه.</p>
<h2>ما الذي ننشره؟</h2>
<p>نجمع إعلانات الوظائف من مصادرها المعلنة، ونضيف مقالات أصلية عن البحث عن عمل والسيرة الذاتية والمقابلات والتطوير المهني. كل مقال مكتوب لفائدة القارئ، وليس لملء صفحات أو حشو كلمات مفتاحية.</p>
<h2>المصادر والإسناد</h2>
<p>يظهر أسفل كل وظيفة رابط المصدر الأصلي واسمه. لا ننسب إعلانات الغير لأنفسنا، وعند الاقتباس من تقارير أو إحصاءات نذكر مصدرها بوضوح.</p>
<h2>المراجعة والتصحيح</h2>
<p>نراجع المقالات قبل النشر لغويًا وتقنيًا، ونحدّثها عند تغيّر المعلومات. إذا اكتشفنا خطأً، نصححه ونذكر التعديل إن كان جوهريًا. نرحب ببلاغات القراء عبر <a href="/contact-us/">اتصل بنا</a> ونراجعها خلال أيام عمل قليلة.</p>
<h2>الاستقلالية والإعلان</h2>
<p>المحتوى التحريري مستقل عن المعلنين. المساحات الإعلانية تُعرض بشكل منفصل وواضح، ولا تؤثر في اختيارنا للموضوعات أو ترتيب الوظائف. لا نقبل محتوى مدفوعًا يظهر كخبر أو مقال دون الإشارة إلى أنه إعلان.</p>
<h2>الوظائف المنتهية</h2>
<p>نحذف أو نحدّث الوظائف المنتهية عند معرفتنا بها، ونستبعد تلقائيًا الإعلانات القديمة. ومع ذلك قد تتغير حالة الإعلان لدى المصدر قبل تحديثنا، لذا تحقق دائمًا من الرابط الأصلي.</p>
<h2>التعليقات</h2>
<p>نرحب بالنقاش المهني، ونحذف التعليقات المسيئة أو الدعائية أو التي تنشر بيانات شخصية للآخرين.</p>
<p>لأي ملاحظة تحريرية: <strong>{$email}</strong>.</p>
HTML;

	$editorial_en = <<<HTML
<p>At <strong>{$site}</strong> we are committed to accurate, useful career content. This page explains how we choose, review and correct what we publish.</p>
<h2>What we publish</h2>
<p>We aggregate job listings from their published sources and write original articles about job searching, CVs, interviews and career development. Every article is written to help the reader, not to fill pages or stuff keywords.</p>
<h2>Sources and attribution</h2>
<p>Each job page links to its original source and names it. We do not present other people’s listings as our own, and when we cite reports or statistics we credit them clearly.</p>
<h2>Review and corrections</h2>
<p>Articles are reviewed for language and accuracy before publication and updated when information changes. When we find an error, we correct it and note material changes. Reader reports are welcome via the <a href="/contact-us-en/">contact page</a> and reviewed within a few business days.</p>
<h2>Independence and advertising</h2>
<p>Editorial content is independent of advertisers. Ad spaces are clearly separated and do not influence our topic selection or job ordering. We do not accept paid content presented as news or editorial without disclosure.</p>
<h2>Expired jobs</h2>
<p>We remove or refresh expired listings when we learn of them and automatically exclude old adverts. The source may still change a listing before our next update, so always verify the original link.</p>
<h2>Comments</h2>
<p>We welcome professional discussion and remove abusive, promotional or privacy-invasive comments.</p>
<p>Editorial questions: <strong>{$email}</strong>.</p>
HTML;

	$faq_ar = <<<HTML
<p>جمعنا هنا أكثر الأسئلة تكرارًا من الباحثين عن عمل وأصحاب العمل. إذا لم تجد إجابتك، راسلنا عبر <a href="/contact-us/">اتصل بنا</a>.</p>
<h2>أسئلة الباحثين عن عمل</h2>
<details><summary>هل التقديم على الوظائف مجاني؟</summary><p>نعم. الموقع مجاني بالكامل للباحثين عن عمل، ولا نطلب أي رسوم مقابل التقديم أو الترشيح. أي جهة تطلب دفعًا باسمنا ليست مرتبطة بنا.</p></details>
<details><summary>كيف أتقدم على وظيفة؟</summary><p>افتح صفحة الوظيفة واقرأ التفاصيل، ثم اضغط زر «التقديم على الوظيفة». سيُوجّهك الزر إلى صفحة المصدر الأصلية أو إلى بريد الجهة المعلنة، حسب ما هو متاح.</p></details>
<details><summary>هل الوظائف حقيقية ومحدثة؟</summary><p>نجمع الإعلانات من مصادر معلنة، ونحدّثها تلقائيًا كل بضع ساعات، ونستبعد المنتهي منها. ومع ذلك قد يتغير الإعلان لدى المصدر، لذا راجع الرابط الأصلي قبل التقديم.</p></details>
<details><summary>لماذا أرى وظائف بالإنجليزية؟</summary><p>بعض المصادر العالمية تنشر إعلاناتها بالإنجليزية. نعرضها كما هي مع تصنيفها ودولتها، ويمكنك تصفية النتائج حسب اللغة أو التصنيف من صفحة الوظائف.</p></details>
<details><summary>هل تساعدون في كتابة السيرة الذاتية؟</summary><p>لدينا قسم مقالات مهنية يشرح خطوات كتابة سيرة متوافقة مع أنظمة الفرز، والاستعداد للمقابلات، والتفاوض على الراتب. المحتوى إرشادي ولا يغني عن مراجعة مختص.</p></details>
<details><summary>كيف أبلّغ عن إعلان منتهٍ أو غير دقيق؟</summary><p>استخدم صفحة الاتصال وأرسل رابط الوظيفة مع وصف المشكلة. نراجع البلاغ ونحدّث أو نحذف الإعلان عند التأكد.</p></details>
<h2>أسئلة أصحاب العمل</h2>
<details><summary>هل يمكنني نشر وظيفة على الموقع؟</summary><p>نعم، يمكن إضافة مصدر RSS أو إرسال تفاصيل الوظيفة عبر صفحة الاتصال. نراجع الطلبات للتأكد من أنها فرص حقيقية ومتوافقة مع سياسة المحتوى.</p></details>
<details><summary>هل تقبلون إعلانات مدفوعة؟</summary><p>نعرض مساحات إعلانية واضحة ومنفصلة عن المحتوى التحريري. تواصل معنا لمعرفة الخيارات المتاحة، ولا نعرض محتوى مدفوعًا يبدو كخبر دون إفصاح.</p></details>
HTML;

	$faq_en = <<<HTML
<p>Here are the questions we hear most often from job seekers and employers. If yours is not covered, use the <a href="/contact-us-en/">contact page</a>.</p>
<h2>For job seekers</h2>
<details><summary>Is applying for jobs free?</summary><p>Yes. The site is completely free for job seekers, and we never charge for applications or referrals. Any party requesting payment in our name is not connected to us.</p></details>
<details><summary>How do I apply for a job?</summary><p>Open the job page, read the details, then use the “Apply for this job” button. It takes you to the original source page or the advertiser’s email, depending on what is available.</p></details>
<details><summary>Are the jobs real and up to date?</summary><p>We collect listings from published sources, refresh them every few hours and exclude expired adverts. The source may still change a listing, so check the original link before applying.</p></details>
<details><summary>Why do I see jobs in English?</summary><p>Some international sources publish in English. We show them as published, with their category and country, and you can filter results by category or location on the jobs page.</p></details>
<details><summary>Do you help with CV writing?</summary><p>Our career articles explain how to write an ATS-friendly CV, prepare for interviews and negotiate salary. The content is guidance and does not replace advice from a qualified professional.</p></details>
<details><summary>How do I report an expired or inaccurate listing?</summary><p>Use the contact page and send the job link with a short description of the problem. We review reports and update or remove the listing once confirmed.</p></details>
<h2>For employers</h2>
<details><summary>Can I publish a job on the site?</summary><p>Yes. You can add an RSS feed or send the role details through the contact page. We review submissions to confirm they are genuine opportunities that fit our content policy.</p></details>
<details><summary>Do you accept paid advertising?</summary><p>We display clear ad spaces separated from editorial content. Contact us for available options; we do not publish paid content that looks like news without disclosure.</p></details>
HTML;

	return array(
		array( 'slug' => 'cookie-policy', 'title' => 'سياسة ملفات تعريف الارتباط', 'content' => $cookies_ar ),
		array( 'slug' => 'cookie-policy-en', 'title' => 'Cookie Policy', 'content' => $cookies_en ),
		array( 'slug' => 'editorial-policy', 'title' => 'سياسة التحرير', 'content' => $editorial_ar ),
		array( 'slug' => 'editorial-policy-en', 'title' => 'Editorial Policy', 'content' => $editorial_en ),
		array( 'slug' => 'faq', 'title' => 'الأسئلة الشائعة', 'content' => $faq_ar ),
		array( 'slug' => 'faq-en', 'title' => 'Frequently Asked Questions', 'content' => $faq_en ),
	);
}

/**
 * Upgrade an existing demo article: categories and one in-article image.
 *
 * @param int                  $post_id Post ID.
 * @param array<string,mixed>  $post    Demo post data.
 * @return void
 */
/**
 * Article image URL for a demo post (topic-specific).
 *
 * @param array $post Demo post data.
 * @return string
 */
function autojobs_demo_post_figure_url( $post ) {
	if ( ! function_exists( 'autojobs_article_cover_file' ) ) {
		return '';
	}

	$file = autojobs_article_cover_file(
		0,
		isset( $post['slug'] ) ? (string) $post['slug'] : '',
		isset( $post['category'] ) ? (array) $post['category'] : array()
	);

	return $file ? trailingslashit( get_template_directory_uri() ) . 'assets/images/articles/' . $file : '';
}

/**
 * Ensure a demo article has one topic image, and refresh its path/alt text.
 *
 * @param string $content Post content.
 * @param array  $post    Demo post data.
 * @param string $lang    ar|en.
 * @return string
 */
function autojobs_demo_content_with_figure( $content, $post, $lang = 'ar' ) {
	$url = autojobs_demo_post_figure_url( $post );

	if ( '' === $url ) {
		return $content;
	}

	$title   = isset( $post[ $lang ]['title'] ) ? (string) $post[ $lang ]['title'] : '';
	$caption = 'ar' === $lang
		? 'صورة تعبيرية عن ' . $title
		: 'Illustrative image: ' . $title;
	$fig     = '<figure class="wp-block-image"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $title ) . '" loading="lazy"><figcaption>' . esc_html( $caption ) . '</figcaption></figure>';

	if ( preg_match( '#<figure[^>]*>.*?</figure>#is', (string) $content, $matches ) ) {
		$figure = $matches[0];
		$figure = preg_replace( '#(<img[^>]+src=")[^"]*#', '$1' . esc_url( $url ), $figure, 1 );
		$figure = preg_replace( '#alt="[^"]*"#', 'alt="' . esc_attr( $title ) . '"', $figure, 1 );

		return str_replace( $matches[0], $figure, (string) $content );
	}

	$new = preg_replace( '/<\/p>/', '</p>' . $fig, (string) $content, 1 );

	return is_string( $new ) ? $new : (string) $content;
}

/**
 * Refresh a demo article image, English body and categories.
 *
 * @param int   $post_id Post ID.
 * @param array $post    Demo post data.
 * @return void
 */
function autojobs_upgrade_demo_post( $post_id, $post ) {
	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return;
	}

	if ( ! empty( $post['category'] ) ) {
		wp_set_object_terms( $post_id, (array) $post['category'], 'category', false );
	}

	if ( isset( $post['en']['content'], $post['en']['excerpt'] ) ) {
		$content_en = str_replace( '{{THEME}}', get_template_directory_uri(), (string) $post['en']['content'] );
		$content_en = autojobs_demo_content_with_figure( $content_en, $post, 'en' );

		update_post_meta( $post_id, '_aj_content_en', $content_en );
		update_post_meta( $post_id, '_aj_excerpt_en', (string) $post['en']['excerpt'] );
	}

	update_post_meta( $post_id, '_aj_demo', '1' );

	$content = (string) get_post_field( 'post_content', $post_id );
	$new     = autojobs_demo_content_with_figure( $content, $post, 'ar' );

	if ( is_string( $new ) && $new !== $content ) {
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => $new,
			)
		);
	}
}

/**
 * Create blog categories with English labels and attach demo posts.
 *
 * @return void
 */
function autojobs_seed_blog_categories() {
	$categories = array(
		'cv-writing'    => array( 'ar' => 'السيرة الذاتية', 'en' => 'CV Writing' ),
		'interviews'    => array( 'ar' => 'المقابلات', 'en' => 'Interviews' ),
		'career-growth' => array( 'ar' => 'التطوير المهني', 'en' => 'Career Growth' ),
		'remote-work'   => array( 'ar' => 'العمل عن بُعد', 'en' => 'Remote Work' ),
		'salary'        => array( 'ar' => 'الرواتب', 'en' => 'Salaries' ),
		'job-search'    => array( 'ar' => 'البحث عن عمل', 'en' => 'Job Search' ),
		'linkedin'      => array( 'ar' => 'لينكدإن', 'en' => 'LinkedIn' ),
	);

	foreach ( $categories as $slug => $names ) {
		$term = get_term_by( 'slug', $slug, 'category' );

		if ( ! $term instanceof WP_Term ) {
			$created = wp_insert_term( $names['ar'], 'category', array( 'slug' => $slug ) );

			if ( is_wp_error( $created ) ) {
				continue;
			}

			$term_id = (int) $created['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}

		update_term_meta( $term_id, '_aj_name_ar', $names['ar'] );
		update_term_meta( $term_id, '_aj_name_en', $names['en'] );
	}
}

/**
 * Blog page, front page fallback and navigation menus.
 *
 * @return void
 */
function autojobs_setup_blog_and_menus() {
	if ( 'page' !== get_option( 'show_on_front' ) && ! (int) get_option( 'page_on_front' ) ) {
		$home_id = autojobs_maybe_create_page( 'home', 'الرئيسية', '' );

		if ( $home_id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}
	}

	$blog = get_page_by_path( 'blog' );

	if ( $blog instanceof WP_Post ) {
		$blog_id = (int) $blog->ID;
	} else {
		$blog_id = autojobs_maybe_create_page( 'blog', 'المدونة', '' );
	}

	if ( $blog_id ) {
		update_post_meta( $blog_id, '_aj_title_en', 'Blog' );
		update_post_meta( $blog_id, '_aj_generated', '1' );

		if ( ! (int) get_option( 'page_for_posts' ) ) {
			update_option( 'page_for_posts', $blog_id );
		}
	}

	autojobs_maybe_create_menus();
}

/**
 * Build primary and legal menus when the theme locations are empty.
 *
 * @return void
 */
function autojobs_maybe_create_menus() {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$changed   = false;

	if ( empty( $locations['primary'] ) ) {
		$menu = wp_get_nav_menu_object( 'القائمة الرئيسية' );
		$menu_id = $menu instanceof WP_Term ? (int) $menu->term_id : (int) wp_create_nav_menu( 'القائمة الرئيسية' );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			$items = array(
				array( 'title' => 'الرئيسية', 'url' => home_url( '/' ) ),
				array( 'title' => 'الوظائف', 'url' => get_post_type_archive_link( 'job' ) ),
				array( 'title' => 'المدونة', 'url' => autojobs_blog_url() ),
				array( 'title' => 'من نحن', 'url' => autojobs_legal_url( 'about' ) ),
				array( 'title' => 'اتصل بنا', 'url' => autojobs_legal_url( 'contact' ) ),
			);

			$existing = wp_get_nav_menu_items( $menu_id );
			$existing = is_array( $existing ) ? $existing : array();

			if ( empty( $existing ) ) {
				foreach ( $items as $item ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $item['title'],
							'menu-item-url'    => $item['url'],
							'menu-item-type'   => 'custom',
							'menu-item-status' => 'publish',
						)
					);
				}
			}

			$locations['primary'] = $menu_id;
			$changed              = true;
		}
	}

	if ( empty( $locations['footer_legal'] ) ) {
		$menu    = wp_get_nav_menu_object( 'روابط قانونية' );
		$menu_id = $menu instanceof WP_Term ? (int) $menu->term_id : (int) wp_create_nav_menu( 'روابط قانونية' );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			$items = array(
				array( 'title' => 'من نحن', 'url' => autojobs_legal_url( 'about' ) ),
				array( 'title' => 'سياسة الخصوصية', 'url' => autojobs_legal_url( 'privacy' ) ),
				array( 'title' => 'سياسة الكوكيز', 'url' => autojobs_legal_url( 'cookies' ) ),
				array( 'title' => 'اتفاقية الاستخدام', 'url' => autojobs_legal_url( 'terms' ) ),
				array( 'title' => 'إخلاء المسؤولية', 'url' => autojobs_legal_url( 'disclaimer' ) ),
				array( 'title' => 'سياسة التحرير', 'url' => autojobs_legal_url( 'editorial' ) ),
				array( 'title' => 'الأسئلة الشائعة', 'url' => autojobs_legal_url( 'faq' ) ),
				array( 'title' => 'اتصل بنا', 'url' => autojobs_legal_url( 'contact' ) ),
			);

			$existing = wp_get_nav_menu_items( $menu_id );
			$existing = is_array( $existing ) ? $existing : array();

			if ( empty( $existing ) ) {
				foreach ( $items as $item ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $item['title'],
							'menu-item-url'    => $item['url'],
							'menu-item-type'   => 'custom',
							'menu-item-status' => 'publish',
						)
					);
				}
			}

			$locations['footer_legal'] = $menu_id;
			$changed                   = true;
		}
	}

	/* Top up menus that already exist but are still missing links. */
	$topups = array(
		'primary'      => array(
			array( 'title' => 'الرئيسية', 'url' => home_url( '/' ) ),
			array( 'title' => 'الوظائف', 'url' => get_post_type_archive_link( 'job' ) ),
			array( 'title' => 'المدونة', 'url' => autojobs_blog_url() ),
			array( 'title' => 'من نحن', 'url' => autojobs_legal_url( 'about' ) ),
			array( 'title' => 'اتصل بنا', 'url' => autojobs_legal_url( 'contact' ) ),
		),
		'footer_legal' => array(
			array( 'title' => 'من نحن', 'url' => autojobs_legal_url( 'about' ) ),
			array( 'title' => 'سياسة الخصوصية', 'url' => autojobs_legal_url( 'privacy' ) ),
			array( 'title' => 'سياسة الكوكيز', 'url' => autojobs_legal_url( 'cookies' ) ),
			array( 'title' => 'اتفاقية الاستخدام', 'url' => autojobs_legal_url( 'terms' ) ),
			array( 'title' => 'إخلاء المسؤولية', 'url' => autojobs_legal_url( 'disclaimer' ) ),
			array( 'title' => 'سياسة التحرير', 'url' => autojobs_legal_url( 'editorial' ) ),
			array( 'title' => 'الأسئلة الشائعة', 'url' => autojobs_legal_url( 'faq' ) ),
			array( 'title' => 'اتصل بنا', 'url' => autojobs_legal_url( 'contact' ) ),
		),
	);

	foreach ( $topups as $location => $items ) {
		$menu_id = isset( $locations[ $location ] ) ? (int) $locations[ $location ] : 0;

		if ( ! $menu_id ) {
			continue;
		}

		$existing = wp_get_nav_menu_items( $menu_id );
		$existing = is_array( $existing ) ? $existing : array();
		$urls     = array();

		foreach ( $existing as $entry ) {
			$urls[] = untrailingslashit( (string) $entry->url );
		}

		foreach ( $items as $item ) {
			if ( in_array( untrailingslashit( $item['url'] ), $urls, true ) ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item['title'],
					'menu-item-url'    => $item['url'],
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
		}
	}

	if ( $changed ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

/**
 * Lightweight cookie notice, dismissible and linked to the cookie policy.
 *
 * @return void
 */
function autojobs_cookie_notice() {
	if ( is_admin() || ! autojobs_option_enabled( 'autojobs_show_cookie_notice', true ) ) {
		return;
	}

	$url = autojobs_legal_url( 'cookies' );
	?>
	<div class="autojobs-cookie" data-autojobs-cookie hidden>
		<p>
			<?php echo autojobs_icon( 'shield', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( autojobs_t( 'cookie_notice' ) ); ?></span>
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( autojobs_t( 'cookie_more' ) ); ?></a>
		</p>
		<button type="button" class="autojobs-btn autojobs-btn--primary autojobs-btn--sm" data-autojobs-cookie-accept>
			<?php echo esc_html( autojobs_t( 'cookie_accept' ) ); ?>
		</button>
	</div>
	<?php
}
add_action( 'wp_footer', 'autojobs_cookie_notice', 30 );
