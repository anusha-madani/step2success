@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Builder | Step2Success</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
        
       

        .template-card {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 2px solid transparent !important;
            border-radius: 16px !important;
            overflow: hidden;
        }
        .template-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08) !important;
        }

        .main-footer {
            background-color: #0f172a;
            color: #94a3b8;
            padding: 40px 0 30px;
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { 
            animation: fadeInDown 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
        }

        /* PRINT CONFIGURATION FOR FORCING COLORS */
        @media print {
            body { 
                background: #ffffff !important; 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important;         
                margin: 0 !important; 
                padding: 0 !important; 
            }
            nav, .main-footer, .btn, button, .min-h-screen, .modal, .modal-backdrop { 
                display: none !important; 
            }
            #print-output-canvas { 
                display: block !important; 
                width: 100% !important;
                height: 100% !important;
            }
        }

        #print-output-canvas { display: none; }


        
        /* Footer Framework */
        .main-footer {
            background-color: #0f172a ;
            color: #94a3b8;
            padding: 70px 0 30px;
        }
        .footer-title {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            letter-spacing: 0.03em;
        }
        .footer-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 40px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }
        .footer-links li {
            margin-bottom: 12px;
        }
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 6px;
        }
        .social-icons a {
            width: 38px;
            height: 38px;
            background: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #f1f5f9;
            margin-right: 10px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .social-icons a:hover {
            background: var(--primary-color);
            color: #ffffff;
            transform: translateY(-4px);
        }
        .copyright-area {
            background: #020617;
            padding: 20px 0;
            margin-top: 50px;
            border-top: 1px solid #1e293b;
        }
    </style>
</head>

<body class="bg-slate-50">


    <div class="min-h-screen py-12 px-4">
        <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border-t-4 border-blue-600 animate-fade-in-down">
            
            <div class="p-8 border-b border-gray-100 bg-gradient-to-r from-white to-slate-50/50">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Resume Builder Workspace</h1>
                <p class="text-gray-500 mt-1">Structure your resume inputs effortlessly.</p>
            </div>

            <form id="resumeForm" onsubmit="event.preventDefault();" class="p-8 space-y-8">
                
                <div class="space-y-5">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center tracking-wide">
                        <span class="bg-blue-600 text-white p-1 px-2 rounded-lg mr-3 text-xs font-semibold">01</span> Personal Blueprint
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Profile Photo (Upload)</label>
                            <input type="file" id="input-photo" accept="image/*" onchange="processProfilePhoto(this)" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer border border-slate-200 rounded-xl p-1.5">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Full Name</label>
                            <input type="text" id="input-name" placeholder="Your name here" class="w-full p-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                            <input type="email" id="input-email" placeholder="your.email@example.com" class="w-full p-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Phone Number</label>
                            <input type="text" id="input-phone" placeholder="0000000000" class="w-full p-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Address / Base Location</label>
                            <input type="text" id="input-address" placeholder="Your address here" class="w-full p-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white text-sm">
                        </div>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center tracking-wide">
                        <span class="bg-blue-600 text-white p-1 px-2 rounded-lg mr-3 text-xs font-semibold">02</span> Academic Milestones
                    </h3>
                    <div id="education-container" class="space-y-4">
                        <div class="p-4 border border-slate-200 rounded-xl bg-slate-50/50 education-row">
                            <input type="text" placeholder="Degree / Program Name (e.g. HDSE / ADC)" class="edu-degree w-full p-2.5 mb-2 rounded-lg border border-slate-200 text-sm">
                            <input type="text" placeholder="Institute / University Name" class="edu-institute w-full p-2.5 rounded-lg border border-slate-200 text-sm italic">
                        </div>
                    </div>
                    <button type="button" onclick="addEducation()" class="inline-flex items-center text-blue-600 font-semibold text-sm mt-2">
                        <i class="fas fa-plus-circle me-2"></i> Append Academic Record
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Core Technical Skills (Comma Separated)</h3>
                        <textarea id="input-skills" rows="3" placeholder="HTML, CSS, JS, PHP, .NET, C#, SQL Server" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Languages Spoken</h3>
                        <textarea id="input-languages" rows="3" placeholder="English, Urdu" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Key Projects</h3>
                        <textarea id="input-projects" rows="4" placeholder="Describe systems built..." class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Work Experience</h3>
                        <textarea id="input-experience" rows="3" placeholder="Previous roles or internships (e.g. None)" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                    </div>
                </div>

                <div class="text-center pt-4">
                    <button type="button" class="btn  px-5 py-3 bg-blue-600 font-bold text-sm tracking-wide border-0" style="border-radius: 12px; background-color:  #004aad; color: white;" data-bs-toggle="modal" data-bs-target="#designModal">
                        <i class="fas fa-layer-group me-2"></i> Deploy Theme & Preview Template
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="designModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
                <div class="modal-header bg-slate-900 text-white py-4 px-6">
                    <h5 class="modal-title fw-bold text-lg"><i class="fas fa-palette me-3 text-blue-400"></i>Select Layout Theme</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-lg-6 p-5 bg-white">
                            <div class="row g-4 text-center">
                                <div class="col-sm-6">
                                    <div class="card template-card h-100 shadow-sm position-relative active-template" onclick="setTemplate(1, this, '#2563eb', '#0f172a')" style="cursor:pointer; border: 2px solid #2563eb;">
                                        <div class="template-badge position-absolute top-0 end-0 bg-blue-600 text-white px-2 py-1 text-xs font-semibold" style="border-bottom-left-radius: 12px;">✓ Selected</div>
                                        <div class="p-4 bg-blue-600 text-white flex items-center justify-content-center" style="min-height: 100px;"><i class="fas fa-code-branch fa-2x"></i></div>
                                        <div class="p-3"><p class="m-0 font-bold text-sm text-slate-800">Modern Blue Archetype</p></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="card template-card h-100 shadow-sm position-relative" onclick="setTemplate(2, this, '#1e293b', '#334155')" style="cursor:pointer; border: 2px solid transparent;">
                                        <div class="template-badge position-absolute top-0 end-0 bg-slate-900 text-white px-2 py-1 text-xs font-semibold d-none" style="border-bottom-left-radius: 12px;">✓ Selected</div>
                                        <div class="p-4 bg-slate-900 text-white flex items-center justify-content-center" style="min-height: 100px;"><i class="fas fa-terminal fa-2x"></i></div>
                                        <div class="p-3"><p class="m-0 font-bold text-sm text-slate-800">Professional Charcoal</p></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 p-5 bg-slate-50 flex flex-column align-items-center justify-content-center border-start">
                            <span class="px-3 py-1 bg-slate-200 text-slate-700 font-bold uppercase text-[10px] rounded-full mb-3">Live Simulation Panel</span>
                            <div id="mini-preview-container" class="shadow-xl bg-white p-4 rounded-xl" style="width: 100%; max-width: 310px; min-height: 350px; font-size: 11px;">
                                <div id="preview-header" class="p-3 rounded-lg text-white mb-4" style="background-color: #2563eb;">
                                    <div class="fw-bold tracking-wide" id="preview-name" style="font-size: 13px;">your resume</div>
                                    <div style="font-size: 9px; opacity: 0.85;">Technology Specialist</div>
                                </div>
                                <div class="space-y-3 text-slate-600">
                                    <div class="font-bold border-b pb-1 text-[9px] uppercase">Education Track</div>
                                    <div class="bg-slate-200 h-2 w-3/4 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" id="template_id" value="1">
                <div class="modal-footer bg-slate-900 border-0 p-4">
                    <button type="button" onclick="compilePrintCanvas();" class="btn btn-primary w-100 py-3 font-bold text-sm bg-blue-600 border-0 hover:bg-blue-700" style="border-radius: 12px;">
                        <i class="fas fa-print me-2"></i> Compile & Launch PDF Print
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="print-output-canvas">
        <table style="width: 100%; min-height: 297mm; border-collapse: collapse; margin: 0; padding: 0;">
            <tr>
                <td id="pdf-sidebar-element" style="width: 32%; background-color: #0f172a; color: #ffffff; vertical-align: top; padding: 45px 25px; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <img id="pdf-photo" src="" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #2563eb; display:none;">
                    </div>
                    
                    <div style="font-size: 11px; text-transform: uppercase; color: #38bdf8; font-weight: bold; border-bottom: 1px solid #334155; padding-bottom: 5px; margin-bottom: 15px; letter-spacing: 1px;">Contact Parameters</div>
                    <p style="font-size: 12px; margin-bottom: 15px; color: #cbd5e1; line-height: 1.4;"><strong>Email:</strong><br><span id="pdf-email"></span></p>
                    <p style="font-size: 12px; margin-bottom: 15px; color: #cbd5e1; line-height: 1.4;"><strong>Phone:</strong><br><span id="pdf-phone"></span></p>
                    <p style="font-size: 12px; margin-bottom: 30px; color: #cbd5e1; line-height: 1.4;"><strong>Address:</strong><br><span id="pdf-address"></span></p>
                    
                    <div style="font-size: 11px; text-transform: uppercase; color: #38bdf8; font-weight: bold; border-bottom: 1px solid #334155; padding-bottom: 5px; margin-bottom: 15px; letter-spacing: 1px;">Languages</div>
                    <p id="pdf-languages" style="font-size: 12px; line-height: 1.5; color: #cbd5e1; white-space: pre-line;"></p>
                </td>

                <td style="width: 68%; background-color: #ffffff; vertical-align: top; padding: 50px 40px;">
                    <div style="border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 30px;">
                        <h1 id="pdf-name-heading" style="font-size: 32px; font-weight: bold; color: #0f172a; text-transform: uppercase; margin: 0; letter-spacing: 1px;"></h1>
                        <div id="pdf-title-node" style="font-size: 13px; font-weight: bold; color: #2563eb; text-transform: uppercase; margin-top: 5px; letter-spacing: 0.5px;">Software Engineer & Web Developer</div>
                    </div>

                    <div style="font-size: 13px; font-weight: bold; color: #0f172a; text-transform: uppercase; border-left: 4px solid #2563eb; padding-left: 12px; margin-bottom: 15px; letter-spacing: 0.5px;">Education Track</div>
                    <div id="pdf-education-render" style="margin-bottom: 30px; font-size: 13px; color: #334155;"></div>

                    <div style="font-size: 13px; font-weight: bold; color: #0f172a; text-transform: uppercase; border-left: 4px solid #2563eb; padding-left: 12px; margin-bottom: 15px; letter-spacing: 0.5px;">Technical Capabilities</div>
                    <p id="pdf-skills-render" style="font-size: 13px; color: #334155; margin-bottom: 30px; line-height: 1.6;"></p>

                    <div style="font-size: 13px; font-weight: bold; color: #0f172a; text-transform: uppercase; border-left: 4px solid #2563eb; padding-left: 12px; margin-bottom: 15px; letter-spacing: 0.5px;">Key Projects</div>
                    <p id="pdf-projects-render" style="font-size: 13px; color: #334155; white-space: pre-line; margin-bottom: 30px; line-height: 1.6;"></p>

                    <div style="font-size: 13px; font-weight: bold; color: #0f172a; text-transform: uppercase; border-left: 4px solid #2563eb; padding-left: 12px; margin-bottom: 15px; letter-spacing: 0.5px;">Work Experience</div>
                    <p id="pdf-experience-render" style="font-size: 13px; color: #334155; white-space: pre-line; line-height: 1.6;"></p>
                </td>
            </tr>
        </table>
    </div>

      <footer class="main-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Step2Success Vision</h5>
                    <p class="small leading-relaxed">Empowering your future with core architectural guidance, specialized skills, and backend engineering execution capabilities. Your deployment starts here.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Sitemap</h5>
                    <ul class="list-unstyled footer-links small">
                        <li><a href="/">Home Console</a></li>
                        <li><a href="{{ route('about') }}">About Infrastructure</a></li>
                        <li><a href="#">System Courses</a></li>
                        <li><a href="#">Contact Protocols</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Base Coordinates</h5>
                    <ul class="list-unstyled footer-links small">
                        <li><i class="fas fa-map-marker-alt text-primary me-2"></i> Karachi, Pakistan</li>
                        <li><i class="fas fa-phone text-primary me-2"></i> +92 300 1234567</li>
                        <li><i class="fas fa-envelope text-primary me-2"></i> core@step2success.com</li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Newsletter Feed</h5>
                    <p class="small mb-3">Subscribe to intercept new development modules.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark border-0 text-white placeholder-slate-500 small" placeholder="Identity secure email..." style="border-radius: 6px 0 0 6px; font-size: 13px;">
                        <button class="btn btn-primary px-4" type="button" style="border-radius: 0 6px 6px 0;">Join</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright-area text-center text-xs tracking-wider">
            <div class="container">
                <p class="mb-0 small">&copy; 2026 <strong>Step2Success</strong>. All Engineering Framework Rights Reserved.</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        let activePrimary = '#2563eb';
        let activeSidebar = '#0f172a';
        let imageBase64Data = ""; // Global variable to store binary base64 stream

        // NEW: Reads file streams locally and loads raw stream asynchronously
        function processProfilePhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imageBase64Data = e.target.result; // Dynamic base64 parsed stream
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function addEducation() {
            const container = document.getElementById('education-container');
            const div = document.createElement('div');
            div.className = "p-4 border border-slate-200 rounded-xl bg-slate-50/50 education-row mt-3";
            div.innerHTML = `
                <input type="text" placeholder="Degree / Program Name" class="edu-degree w-full p-2.5 mb-2 rounded-lg border border-slate-200 text-sm">
                <input type="text" placeholder="Institute / University Name" class="edu-institute w-full p-2.5 rounded-lg border border-slate-200 text-sm italic">
            `;
            container.appendChild(div);
        }

        function setTemplate(id, element, primaryColor, sidebarColor) {
            document.getElementById('template_id').value = id;
            activePrimary = primaryColor;
            activeSidebar = sidebarColor;
            
            document.querySelectorAll('.template-card').forEach(card => {
                card.style.borderColor = 'transparent';
                const badge = card.querySelector('.template-badge');
                if(badge) badge.classList.add('d-none');
            });
            
            element.style.borderColor = primaryColor;
            const activeBadge = element.querySelector('.template-badge');
            if(activeBadge) activeBadge.classList.remove('d-none');
            
            document.getElementById('preview-header').style.backgroundColor = primaryColor;
            const inputName = document.getElementById('input-name').value;
            document.getElementById('preview-name').innerText = inputName.trim() !== "" ? inputName : "Your Name";
        }

        function compilePrintCanvas() {
            document.getElementById('pdf-name-heading').innerText = document.getElementById('input-name').value || 'your name';
            document.getElementById('pdf-email').innerText = document.getElementById('input-email').value || 'yourmail@gmail.com';
            document.getElementById('pdf-phone').innerText = document.getElementById('input-phone').value || '012345678910';
            document.getElementById('pdf-address').innerText = document.getElementById('input-address').value || 'Karachi, Pakistan';
            document.getElementById('pdf-skills-render').innerText = document.getElementById('input-skills').value;
            document.getElementById('pdf-languages').innerText = document.getElementById('input-languages').value;
            document.getElementById('pdf-projects-render').innerText = document.getElementById('input-projects').value;
            document.getElementById('pdf-experience-render').innerText = document.getElementById('input-experience').value;

            // Render uploaded photo onto the print matrix view node
            const pdfPhoto = document.getElementById('pdf-photo');
            if(imageBase64Data !== "") {
                pdfPhoto.src = imageBase64Data;
                pdfPhoto.style.display = "inline-block";
            } else {
                pdfPhoto.style.display = "none";
            }

            document.getElementById('pdf-sidebar-element').style.backgroundColor = activeSidebar;
            document.getElementById('pdf-title-node').style.color = activePrimary;

            const eduRows = document.querySelectorAll('.education-row');
            let eduHtml = '';
            eduRows.forEach(row => {
                const degree = row.querySelector('.edu-degree').value;
                const institute = row.querySelector('.edu-institute').value;
                if(degree.trim() !== "") {
                    eduHtml += `<div style="margin-bottom: 12px; line-height: 1.4;"><strong>${degree}</strong><br><span style="color:#64748b; font-style:italic; font-size:12px;">${institute}</span></div>`;
                }
            });
            document.getElementById('pdf-education-render').innerHTML = eduHtml || 'Academic details unpopulated.';

            const modalEl = document.getElementById('designModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) { modal.hide(); }

            setTimeout(() => { window.print(); }, 400);
        }
    </script>
</body>
</html>
@endsection