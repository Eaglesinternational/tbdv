@extends('layouts.app')
@section('title', $user->isParent() ? 'Parent Tutoring Agreement' : 'Contractor Agreement')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-0" style="color:#1a3c6e;">
                            📄 {{ $user->isParent() ? 'Parent / Guardian Tutoring Services Agreement' : 'Independent Tutor Contractor Agreement' }}
                        </h5>
                        @if($readOnly)
                            <p class="text-muted small mb-0">
                                Signed as <strong>{{ $user->contract_signed_name }}</strong>
                                on <strong>{{ $user->contract_accepted_at->format('d F Y, h:i A') }}</strong>
                                &bull; Version: {{ $user->contract_version }}
                            </p>
                        @else
                            <p class="text-muted small mb-0">Read the full agreement below, then sign at the bottom to proceed.</p>
                        @endif
                    </div>
                    @if($readOnly)
                    <a href="{{ route('contract.download') }}" class="btn btn-outline-primary btn-sm">⬇️ Download PDF</a>
                    @endif
                </div>
            </div>

            <div class="card-body p-0">
                <div class="px-4 py-4" style="max-height:600px; overflow-y:auto; border-bottom:1px solid #eee; font-size:14px; line-height:1.75;">

                    @if($user->isParent())
                        {{-- ===== PARENT / GUARDIAN TUTORING SERVICES AGREEMENT ===== --}}
                        <div class="text-center mb-4">
                            <h5 class="fw-bold text-uppercase mb-1">Tonybede Destiny Builders</h5>
                            <h6 class="fw-bold text-uppercase">Parent / Guardian Tutoring Services Agreement</h6>
                        </div>

                        <p>This Tutoring Services Agreement (the "Agreement") is made and entered into as of
                        <strong>{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</strong>
                        (the "Effective Date"), by and between: <strong>Tonybede Destiny Builders ("TDB" or "the Agency")</strong>, with registered address, and</p>

                        <p>
                            <strong>Parent/Guardian Name:</strong> {{ $user->name }}<br>
                            <strong>Email / Phone:</strong> {{ $user->email }} / {{ $user->phone ?? '—' }}
                        </p>
                        <p class="text-muted small">(TDB and the Parent/Guardian are each a "Party" and together the "Parties").</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">1. Purpose</h6>
                        <p>TDB operates an online platform that connects vetted, professional, Africa-based private tutors with students and parents, including members of the African diaspora, for academic support across sciences, humanities, business studies, and languages (including but not limited to English, French, Igbo, Yoruba, and Edo). This Agreement governs the terms on which TDB will source, assign, and coordinate a tutor ("Tutor") to provide tutoring services to the student(s) named above ("Student(s)").</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">2. Scope of Services</h6>
                        <ul>
                            <li>TDB shall identify and assign a suitably qualified Tutor matched to the Student's subject(s), level, and learning goals, as agreed with the Parent/Guardian in the enrollment form.</li>
                            <li>Tutoring sessions shall be delivered online via video call (or such platform as the Parties agree) unless an in-person arrangement is separately agreed in writing.</li>
                            <li>TDB acts as the coordinating agency and intermediary; TDB does not itself deliver the tutoring but is responsible for Tutor sourcing, vetting, scheduling support, quality monitoring, and payment administration.</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">3. Fees and Payment</h6>
                        <p><strong>3.1 Hourly Rate.</strong> The tutoring fee is a flat rate of USD $25.00 (twenty-five United States Dollars) per sixty (60) minute session, payable by the Parent/Guardian to TDB.</p>
                        <p><strong>3.2 Billing Cycle.</strong> Fees are billed and payable in advance / at the end of each calendar month based on sessions scheduled or completed, via the payment method(s) supported on the TDB platform.</p>
                        <p><strong>3.3 Late Payment.</strong> Invoices not settled within seven (7) days of the due date may result in suspension of tutoring sessions until payment is received. TDB reserves the right to charge a late fee not exceeding 5% of the overdue amount per month.</p>
                        <p><strong>3.4 No Direct Payment to Tutor.</strong> The Parent/Guardian agrees to make all payments through TDB and not directly to the Tutor. All fees collected are processed by TDB, which separately compensates the Tutor under its own agreement with the Tutor.</p>
                        <p><strong>3.5 Refunds.</strong> Sessions cancelled by the Parent/Guardian with at least twenty-four (24) hours' notice may be rescheduled at no charge. Fees for completed sessions are non-refundable. TDB's refund and credit policy for platform-side cancellations is available on request.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">4. Scheduling, Cancellation, and Attendance</h6>
                        <ul>
                            <li>Sessions must be cancelled or rescheduled at least twenty-four (24) hours in advance; late cancellations or no-shows by the Student may be billed in full at TDB's discretion.</li>
                            <li>TDB will use reasonable efforts to notify the Parent/Guardian promptly of any Tutor-side cancellation and to offer a make-up session.</li>
                            <li>Persistent unavailability or disengagement by the Student may be grounds for TDB to review or pause the arrangement.</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">5. Tutor Assignment, Replacement, and Quality</h6>
                        <ul>
                            <li>TDB selects Tutors based on subject expertise, experience, and background screening, but does not guarantee any particular academic outcome.</li>
                            <li>If the Parent/Guardian is dissatisfied with the assigned Tutor, TDB will, upon written request, propose a suitable replacement Tutor within a reasonable timeframe.</li>
                            <li>The Parent/Guardian agrees not to engage the assigned Tutor privately, outside the TDB platform, for the duration of this Agreement and for twelve (12) months thereafter (see Clause 9, Non-Circumvention).</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">6. Parent/Guardian Responsibilities</h6>
                        <ul>
                            <li>Ensure the Student attends scheduled sessions on time and with a stable internet connection and appropriate device, where sessions are conducted online.</li>
                            <li>Provide accurate information about the Student's academic level, needs, and any relevant learning considerations.</li>
                            <li>Treat the assigned Tutor with courtesy and professionalism, and promptly raise any concerns with TDB rather than directly disciplining or dismissing the Tutor.</li>
                            <li>Ensure a parent or responsible adult is reasonably available or reachable during sessions involving minors.</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">7. Child Safety and Conduct</h6>
                        <p>TDB requires all Tutors to conduct sessions professionally and appropriately at all times. The Parent/Guardian is encouraged to monitor or spot-check sessions where practicable, particularly for younger children, and to report any concerns about a Tutor's conduct to TDB immediately. TDB will investigate any such report and may suspend or terminate a Tutor's engagement pending review.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">8. Confidentiality and Data Protection</h6>
                        <p>Both Parties agree to keep confidential any personal, academic, or contact information shared for the purposes of this Agreement, and to use it solely for delivering and administering the tutoring service, except where disclosure is required by law.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">9. Non-Circumvention</h6>
                        <p>In consideration of TDB's sourcing, vetting, and coordination services, the Parent/Guardian agrees not to solicit, engage, or pay any Tutor introduced through TDB directly (i.e., outside the TDB platform and fee structure) during the term of this Agreement and for twelve (12) months after its termination, without TDB's prior written consent. Breach of this clause may result in a placement fee equivalent to three (3) months of the Tutor's average billed hours at the then-current rate.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">10. Limitation of Liability</h6>
                        <p>TDB acts as an intermediary connecting Parents/Guardians with independent Tutors and does not guarantee specific academic results. To the maximum extent permitted by law, TDB's aggregate liability under this Agreement shall not exceed the total fees paid by the Parent/Guardian in the three (3) months preceding the claim. TDB shall not be liable for indirect, incidental, or consequential damages.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">11. Term and Termination</h6>
                        <p>This Agreement commences on the Effective Date and continues on a month-to-month basis until terminated by either Party with fourteen (14) days' written notice. TDB may suspend or terminate services immediately in cases of non-payment, abusive conduct, or breach of this Agreement.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">12. Dispute Resolution and Governing Law</h6>
                        <p>The Parties shall first attempt to resolve any dispute amicably through good-faith negotiation. Unresolved disputes shall be referred to mediation, and if unresolved, shall be subject to the exclusive jurisdiction of the applicable courts, governed by the applicable laws.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">13. Entire Agreement</h6>
                        <p>This Agreement, together with any enrollment form and TDB's published policies, constitutes the entire agreement between the Parties regarding its subject matter and supersedes all prior discussions or understandings.</p>

                        <hr class="my-4">
                        <h6 class="fw-bold" style="color:#1a3c6e;">Signatures</h6>
                        <p class="small">IN WITNESS WHEREOF, the Parties have executed this Agreement as of the Effective Date.</p>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p class="fw-bold small mb-1" style="color:#1a3c6e;">For Tonybede Destiny Builders</p>
                                <p class="small mb-1">Name: <span class="border-bottom d-inline-block" style="min-width:160px;">Tonybede Destiny Builders</span></p>
                                <p class="small mb-1">Title: <span class="border-bottom d-inline-block" style="min-width:160px;">Director / Agency</span></p>
                                <p class="small mb-1">Date: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="fw-bold small mb-1" style="color:#1a3c6e;">For the Parent/Guardian</p>
                                <p class="small mb-1">Name: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_signed_name : $user->name }}</span></p>
                                <p class="small mb-1">Date: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</span></p>
                            </div>
                        </div>

                    @else
                        {{-- ===== TUTOR INDEPENDENT CONTRACTOR AGREEMENT ===== --}}
                        <div class="text-center mb-4">
                            <h5 class="fw-bold text-uppercase mb-1">Tonybede Destiny Builders</h5>
                            <h6 class="fw-bold text-uppercase">Independent Tutor Contractor Agreement</h6>
                        </div>

                        <p>This Independent Contractor Agreement (the "Agreement") is made and entered into as of
                        <strong>{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</strong>
                        (the "Effective Date"), by and between: <strong>Tonybede Destiny Builders ("TDB" or "the Agency")</strong>, with registered address, and</p>
                        <p>
                            <strong>Tutor Name:</strong> {{ $user->name }}<br>
                            <strong>Email / Phone:</strong> {{ $user->email }} / {{ $user->phone ?? '—' }}
                        </p>
                        <p class="text-muted small">(TDB and the Tutor are each a "Party" and together the "Parties").</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">1. Engagement</h6>
                        <p>TDB engages the Tutor, and the Tutor accepts engagement, to provide online (and where applicable, in-person) academic tutoring services to students referred by TDB ("Students"), on the terms of this Agreement.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">2. Independent Contractor Status</h6>
                        <p>The Tutor is engaged as an independent contractor and not as an employee, partner, or agent of TDB. Nothing in this Agreement creates an employment relationship. The Tutor is solely responsible for their own tax obligations, statutory contributions, and any applicable business registration in their jurisdiction. The Tutor is free to accept or decline specific assignments and may provide services to other clients, subject to Clause 8 (Non-Solicitation).</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">3. Scope of Services</h6>
                        <ul>
                            <li>Deliver scheduled tutoring sessions to assigned Students professionally, punctually, and in accordance with the lesson plan or curriculum agreed with the Parent/Guardian and TDB.</li>
                            <li>Maintain accurate records of sessions delivered, including date, duration, Student name, and topics covered, submitted via the TDB platform or reporting format specified by TDB.</li>
                            <li>Communicate promptly with TDB regarding scheduling conflicts, Student progress concerns, or any issues arising during sessions.</li>
                            <li>Conduct sessions using a stable internet connection, appropriate technology, and a professional setting/background.</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">4. Compensation</h6>
                        <p><strong>4.1 Billing Rate.</strong> Tutoring services are billed to Parents/Guardians by TDB at USD $25.00 per hour.</p>
                        <p><strong>4.2 Revenue Split.</strong> The Tutor shall receive seventy percent (70%) of the hourly fee for each verified hour of tutoring delivered (i.e., USD $17.50 per hour at the current rate), and TDB retains thirty percent (30%) as its agency commission.</p>
                        <p><strong>4.3 Payment Cycle.</strong> Payments to the Tutor are made monthly, in arrears, based on the total verified hours logged and confirmed for the preceding calendar month. Payment shall be made within seven (7) business days following month-end reconciliation.</p>
                        <p><strong>4.4 Hour Verification.</strong> Hours are verified against session records confirmed by the Parent/Guardian or tracked via the TDB platform. The Tutor is responsible for submitting accurate session logs; disputed hours will be reviewed jointly before payment.</p>
                        <p><strong>4.5 Payment Method.</strong> Payment shall be made via the method agreed between the Parties (e.g., bank transfer, mobile money, or supported online payment processor). The Tutor is responsible for any fees charged by their receiving bank or payment provider.</p>
                        <p><strong>4.6 Rate Changes.</strong> Any change to the hourly rate or revenue split shall be communicated in writing at least thirty (30) days in advance and shall not apply retroactively.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">5. Tutor Qualifications and Conduct</h6>
                        <ul>
                            <li>The Tutor warrants that they possess the qualifications, subject expertise, and experience represented to TDB during onboarding, and will promptly disclose any material change in circumstances affecting their fitness to tutor.</li>
                            <li>The Tutor agrees to complete any vetting, background screening, or orientation reasonably required by TDB prior to and during engagement.</li>
                            <li>The Tutor shall at all times behave professionally and appropriately toward Students, particularly minors, and shall immediately report any safeguarding concern to TDB.</li>
                            <li>The Tutor shall not request or accept payment directly from Parents/Guardians outside the TDB payment structure (see Clause 8).</li>
                        </ul>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">6. Confidentiality and Data Protection</h6>
                        <p>The Tutor shall keep confidential all personal data, contact information, and academic details of Students and Parents/Guardians obtained through this engagement, and shall use such information solely for the purpose of delivering tutoring services. This obligation survives termination of this Agreement.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">7. Intellectual Property</h6>
                        <p>Any lesson materials, curricula, or branded resources provided by TDB remain the property of TDB. Original teaching materials independently created by the Tutor remain the Tutor's property, save that TDB retains a non-exclusive license to use materials submitted for the purpose of Student instruction and quality review.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">8. Non-Solicitation and Non-Circumvention</h6>
                        <p>During the term of this Agreement and for twelve (12) months after its termination, the Tutor agrees not to solicit, accept, or provide tutoring services directly to any Student or Parent/Guardian introduced through TDB, outside of the TDB platform and fee structure, without TDB's prior written consent. Breach of this clause may result in TDB seeking damages equivalent to three (3) months of the Tutor's average monthly earnings from the affected Student relationship(s).</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">9. Termination</h6>
                        <p>Either Party may terminate this Agreement with fourteen (14) days' written notice. TDB may terminate immediately for cause, including but not limited to: breach of the Non-Solicitation clause, misconduct toward a Student, falsification of session records, or repeated unexplained absence from scheduled sessions. Upon termination, the Tutor shall be paid for all verified hours completed up to the termination date, in accordance with Clause 4.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">10. Indemnification and Liability</h6>
                        <p>The Tutor agrees to indemnify TDB against claims arising from the Tutor's misconduct, negligence, or breach of this Agreement. TDB's liability to the Tutor under this Agreement is limited to unpaid compensation properly due for services rendered.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">11. Dispute Resolution and Governing Law</h6>
                        <p>The Parties shall first attempt to resolve any dispute amicably through good-faith negotiation. Unresolved disputes shall be referred to mediation, and if unresolved, shall be subject to the exclusive jurisdiction of the applicable courts, governed by the applicable laws.</p>

                        <h6 class="fw-bold mt-4" style="color:#1a3c6e;">12. Entire Agreement</h6>
                        <p>This Agreement constitutes the entire agreement between the Parties regarding the Tutor's engagement and supersedes all prior discussions or understandings, whether written or oral.</p>

                        <hr class="my-4">
                        <h6 class="fw-bold" style="color:#1a3c6e;">Signatures</h6>
                        <p class="small">IN WITNESS WHEREOF, the Parties have executed this Agreement as of the Effective Date.</p>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p class="fw-bold small mb-1" style="color:#1a3c6e;">For Tonybede Destiny Builders</p>
                                <p class="small mb-1">Name: <span class="border-bottom d-inline-block" style="min-width:160px;">Tonybede Destiny Builders</span></p>
                                <p class="small mb-1">Title: <span class="border-bottom d-inline-block" style="min-width:160px;">Director / Agency</span></p>
                                <p class="small mb-1">Date: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="fw-bold small mb-1" style="color:#1a3c6e;">For the Tutor</p>
                                <p class="small mb-1">Name: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_signed_name : $user->name }}</span></p>
                                <p class="small mb-1">Date: <span class="border-bottom d-inline-block" style="min-width:160px;">{{ $readOnly ? $user->contract_accepted_at->format('d F Y') : now()->format('d F Y') }}</span></p>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Sign form --}}
                <div class="px-4 py-4">
                    @if($readOnly)
                        <div class="alert alert-success mb-0 d-flex align-items-center gap-3">
                            <span class="fs-4">✅</span>
                            <div>
                                <strong>Agreement signed.</strong>
                                You signed this contract as <strong>{{ $user->contract_signed_name }}</strong>
                                on {{ $user->contract_accepted_at->format('d F Y \a\t h:i A') }}.
                                <a href="{{ route('contract.download') }}" class="ms-2">Download a copy ⬇️</a>
                            </div>
                        </div>
                    @else
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        <form method="POST" action="{{ route('contract.accept') }}">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Type your full name to sign <span class="text-danger">*</span></label>
                                    <input type="text" name="signed_name"
                                           class="form-control @error('signed_name') is-invalid @enderror"
                                           placeholder="e.g. John Doe"
                                           value="{{ old('signed_name', $user->name) }}" required>
                                    <div class="form-text">This acts as your electronic signature.</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="accepted" id="accepted" value="1" required>
                                        <label class="form-check-label small" for="accepted">
                                            I have read, understood, and agree to all terms of this
                                            {{ $user->isParent() ? 'Parent / Guardian Tutoring Services Agreement' : 'Independent Tutor Contractor Agreement' }}.
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary px-4" style="background:#1a3c6e;border-color:#1a3c6e;">
                                    ✍️ Sign &amp; Continue
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
