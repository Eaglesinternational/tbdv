<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; line-height: 1.7; }
        .header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #1a3c6e; padding-bottom: 12px; }
        .header h1 { font-size: 16px; text-transform: uppercase; margin: 0 0 4px; color: #1a3c6e; }
        .header h2 { font-size: 13px; text-transform: uppercase; margin: 0; color: #1a3c6e; }
        h3 { font-size: 13px; color: #1a3c6e; margin: 18px 0 6px; }
        p, li { margin: 0 0 8px; }
        ul { padding-left: 18px; }
        .signed-box { margin-top: 30px; border-top: 1px solid #ccc; padding-top: 16px; }
        .sig-col { width: 50%; display: inline-block; vertical-align: top; padding-right: 20px; }
        .sig-line { border-bottom: 1px solid #333; min-width: 180px; display: inline-block; margin-bottom: 4px; }
        .badge { background: #1a3c6e; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .footer { margin-top: 40px; font-size: 10px; color: #888; text-align: center; border-top: 1px solid #eee; padding-top: 8px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Tonybede Destiny Builders</h1>
    @if($user->isParent())
        <h2>Parent / Guardian Tutoring Services Agreement</h2>
    @else
        <h2>Independent Tutor Contractor Agreement</h2>
    @endif
</div>

@if($user->isParent())
{{-- ===== PARENT PDF ===== --}}
<p>This Tutoring Services Agreement is made and entered into as of
<strong>{{ $user->contract_accepted_at->format('d F Y') }}</strong>, by and between:
<strong>Tonybede Destiny Builders ("TDB")</strong>, and</p>
<p><strong>Parent/Guardian Name:</strong> {{ $user->name }}<br>
<strong>Email / Phone:</strong> {{ $user->email }} / {{ $user->phone ?? '—' }}</p>

<h3>1. Purpose</h3>
<p>TDB operates an online platform connecting vetted, professional, Africa-based private tutors with students and parents for academic support across sciences, humanities, business studies, and languages. This Agreement governs the terms on which TDB will source, assign, and coordinate a Tutor to provide tutoring services to the Student(s) named above.</p>

<h3>2. Scope of Services</h3>
<ul>
    <li>TDB shall identify and assign a suitably qualified Tutor matched to the Student's subject(s), level, and learning goals.</li>
    <li>Tutoring sessions shall be delivered online via video call unless an in-person arrangement is separately agreed in writing.</li>
    <li>TDB acts as the coordinating agency and intermediary; responsible for Tutor sourcing, vetting, scheduling support, quality monitoring, and payment administration.</li>
</ul>

<h3>3. Fees and Payment</h3>
<p><strong>3.1 Hourly Rate.</strong> The tutoring fee is a flat rate of USD $25.00 per sixty (60) minute session, payable by the Parent/Guardian to TDB.</p>
<p><strong>3.2 Billing Cycle.</strong> Fees are billed and payable in advance / at the end of each calendar month based on sessions scheduled or completed, via the payment method(s) supported on the TDB platform.</p>
<p><strong>3.3 Late Payment.</strong> Invoices not settled within seven (7) days of the due date may result in suspension of tutoring sessions. TDB reserves the right to charge a late fee not exceeding 5% of the overdue amount per month.</p>
<p><strong>3.4 No Direct Payment to Tutor.</strong> The Parent/Guardian agrees to make all payments through TDB and not directly to the Tutor.</p>
<p><strong>3.5 Refunds.</strong> Sessions cancelled with at least twenty-four (24) hours' notice may be rescheduled at no charge. Fees for completed sessions are non-refundable.</p>

<h3>4. Scheduling, Cancellation, and Attendance</h3>
<ul>
    <li>Sessions must be cancelled or rescheduled at least twenty-four (24) hours in advance; late cancellations or no-shows may be billed in full at TDB's discretion.</li>
    <li>TDB will use reasonable efforts to notify the Parent/Guardian promptly of any Tutor-side cancellation and to offer a make-up session.</li>
    <li>Persistent unavailability or disengagement by the Student may be grounds for TDB to review or pause the arrangement.</li>
</ul>

<h3>5. Tutor Assignment, Replacement, and Quality</h3>
<ul>
    <li>TDB selects Tutors based on subject expertise, experience, and background screening, but does not guarantee any particular academic outcome.</li>
    <li>If the Parent/Guardian is dissatisfied with the assigned Tutor, TDB will, upon written request, propose a suitable replacement Tutor within a reasonable timeframe.</li>
    <li>The Parent/Guardian agrees not to engage the assigned Tutor privately, outside the TDB platform, for the duration of this Agreement and for twelve (12) months thereafter (see Clause 9).</li>
</ul>

<h3>6. Parent/Guardian Responsibilities</h3>
<ul>
    <li>Ensure the Student attends scheduled sessions on time and with a stable internet connection and appropriate device.</li>
    <li>Provide accurate information about the Student's academic level, needs, and any relevant learning considerations.</li>
    <li>Treat the assigned Tutor with courtesy and professionalism, and promptly raise any concerns with TDB.</li>
    <li>Ensure a parent or responsible adult is reasonably available or reachable during sessions involving minors.</li>
</ul>

<h3>7. Child Safety and Conduct</h3>
<p>TDB requires all Tutors to conduct sessions professionally and appropriately at all times. The Parent/Guardian is encouraged to monitor or spot-check sessions where practicable, particularly for younger children, and to report any concerns about a Tutor's conduct to TDB immediately.</p>

<h3>8. Confidentiality and Data Protection</h3>
<p>Both Parties agree to keep confidential any personal, academic, or contact information shared for the purposes of this Agreement, and to use it solely for delivering and administering the tutoring service, except where disclosure is required by law.</p>

<h3>9. Non-Circumvention</h3>
<p>The Parent/Guardian agrees not to solicit, engage, or pay any Tutor introduced through TDB directly, outside the TDB platform and fee structure, during the term of this Agreement and for twelve (12) months after its termination, without TDB's prior written consent.</p>

<h3>10. Limitation of Liability</h3>
<p>TDB's aggregate liability under this Agreement shall not exceed the total fees paid by the Parent/Guardian in the three (3) months preceding the claim. TDB shall not be liable for indirect, incidental, or consequential damages.</p>

<h3>11. Term and Termination</h3>
<p>This Agreement continues on a month-to-month basis until terminated by either Party with fourteen (14) days' written notice. TDB may suspend or terminate services immediately in cases of non-payment, abusive conduct, or breach of this Agreement.</p>

<h3>12. Dispute Resolution and Governing Law</h3>
<p>Disputes shall first be resolved through good-faith negotiation, then mediation, and if unresolved, through the exclusive jurisdiction of the applicable courts.</p>

<h3>13. Entire Agreement</h3>
<p>This Agreement, together with any enrollment form and TDB's published policies, constitutes the entire agreement between the Parties and supersedes all prior discussions or understandings.</p>

<div class="signed-box">
    <p><strong>IN WITNESS WHEREOF</strong>, the Parties have executed this Agreement as of the Effective Date.</p>
    <div>
        <div class="sig-col">
            <p style="color:#1a3c6e;"><strong>For Tonybede Destiny Builders</strong></p>
            <p>Name: <span class="sig-line">Tonybede Destiny Builders</span></p>
            <p>Title: <span class="sig-line">Director / Agency</span></p>
            <p>Date: <span class="sig-line">{{ $user->contract_accepted_at->format('d F Y') }}</span></p>
        </div>
        <div class="sig-col">
            <p style="color:#1a3c6e;"><strong>For the Parent/Guardian</strong></p>
            <p>Name: <span class="sig-line">{{ $user->contract_signed_name }}</span></p>
            <p>Date: <span class="sig-line">{{ $user->contract_accepted_at->format('d F Y') }}</span></p>
            <p><span class="badge">Electronically Signed</span></p>
        </div>
    </div>
</div>

@else
{{-- ===== TUTOR PDF ===== --}}
<p>This Independent Contractor Agreement is made and entered into as of
<strong>{{ $user->contract_accepted_at->format('d F Y') }}</strong>, by and between:
<strong>Tonybede Destiny Builders ("TDB")</strong>, and</p>
<p><strong>Tutor Name:</strong> {{ $user->name }}<br>
<strong>Email / Phone:</strong> {{ $user->email }} / {{ $user->phone ?? '—' }}</p>

<h3>1. Engagement</h3>
<p>TDB engages the Tutor to provide online (and where applicable, in-person) academic tutoring services to students referred by TDB ("Students"), on the terms of this Agreement.</p>

<h3>2. Independent Contractor Status</h3>
<p>The Tutor is engaged as an independent contractor and not as an employee, partner, or agent of TDB. The Tutor is solely responsible for their own tax obligations, statutory contributions, and any applicable business registration in their jurisdiction.</p>

<h3>3. Scope of Services</h3>
<ul>
    <li>Deliver scheduled tutoring sessions professionally, punctually, and in accordance with the lesson plan agreed with the Parent/Guardian and TDB.</li>
    <li>Maintain accurate records of sessions delivered, submitted via the TDB platform.</li>
    <li>Communicate promptly with TDB regarding scheduling conflicts or Student progress concerns.</li>
    <li>Conduct sessions using a stable internet connection and a professional setting/background.</li>
</ul>

<h3>4. Compensation</h3>
<p><strong>4.1 Billing Rate.</strong> Tutoring services are billed to Parents/Guardians by TDB at USD $25.00 per hour.</p>
<p><strong>4.2 Revenue Split.</strong> The Tutor receives 70% (USD $17.50/hr); TDB retains 30% as agency commission.</p>
<p><strong>4.3 Payment Cycle.</strong> Payments are made monthly, in arrears, within seven (7) business days following month-end reconciliation.</p>
<p><strong>4.4 Hour Verification.</strong> Hours are verified against session records confirmed by the Parent/Guardian or tracked via the TDB platform.</p>
<p><strong>4.5 Payment Method.</strong> Payment shall be made via the method agreed between the Parties.</p>
<p><strong>4.6 Rate Changes.</strong> Any change to the hourly rate shall be communicated in writing at least thirty (30) days in advance.</p>

<h3>5. Tutor Qualifications and Conduct</h3>
<ul>
    <li>The Tutor warrants they possess the qualifications represented to TDB during onboarding.</li>
    <li>The Tutor agrees to complete any vetting or background screening required by TDB.</li>
    <li>The Tutor shall behave professionally toward Students and immediately report any safeguarding concern to TDB.</li>
    <li>The Tutor shall not accept payment directly from Parents/Guardians outside the TDB payment structure.</li>
</ul>

<h3>6. Confidentiality and Data Protection</h3>
<p>The Tutor shall keep confidential all personal data of Students and Parents/Guardians obtained through this engagement. This obligation survives termination of this Agreement.</p>

<h3>7. Intellectual Property</h3>
<p>Any lesson materials provided by TDB remain TDB's property. TDB retains a non-exclusive license to use materials submitted by the Tutor for Student instruction and quality review.</p>

<h3>8. Non-Solicitation and Non-Circumvention</h3>
<p>For twelve (12) months after termination, the Tutor agrees not to solicit or provide tutoring services directly to any Student or Parent/Guardian introduced through TDB, without TDB's prior written consent.</p>

<h3>9. Termination</h3>
<p>Either Party may terminate with fourteen (14) days' written notice. TDB may terminate immediately for cause including misconduct, falsification of records, or repeated unexplained absence. The Tutor shall be paid for all verified hours completed up to the termination date.</p>

<h3>10. Indemnification and Liability</h3>
<p>The Tutor agrees to indemnify TDB against claims arising from the Tutor's misconduct or breach. TDB's liability is limited to unpaid compensation properly due for services rendered.</p>

<h3>11. Dispute Resolution and Governing Law</h3>
<p>Disputes shall first be resolved through good-faith negotiation, then mediation, and if unresolved, through the exclusive jurisdiction of the applicable courts.</p>

<h3>12. Entire Agreement</h3>
<p>This Agreement constitutes the entire agreement between the Parties and supersedes all prior discussions or understandings, whether written or oral.</p>

<div class="signed-box">
    <p><strong>IN WITNESS WHEREOF</strong>, the Parties have executed this Agreement as of the Effective Date.</p>
    <div>
        <div class="sig-col">
            <p style="color:#1a3c6e;"><strong>For Tonybede Destiny Builders</strong></p>
            <p>Name: <span class="sig-line">Tonybede Destiny Builders</span></p>
            <p>Title: <span class="sig-line">Director / Agency</span></p>
            <p>Date: <span class="sig-line">{{ $user->contract_accepted_at->format('d F Y') }}</span></p>
        </div>
        <div class="sig-col">
            <p style="color:#1a3c6e;"><strong>For the Tutor</strong></p>
            <p>Name: <span class="sig-line">{{ $user->contract_signed_name }}</span></p>
            <p>Date: <span class="sig-line">{{ $user->contract_accepted_at->format('d F Y') }}</span></p>
            <p><span class="badge">Electronically Signed</span></p>
        </div>
    </div>
</div>
@endif

<div class="footer">
    Version: {{ $user->contract_version }} &bull; Generated: {{ now()->format('d F Y, h:i A') }} &bull; Tonybede Destiny Builders &copy; {{ date('Y') }}
</div>

</body>
</html>
