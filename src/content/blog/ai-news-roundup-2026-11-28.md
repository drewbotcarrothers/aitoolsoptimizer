---
title: "AI News Roundup – November 28, 2026"
description: "Today’s AI news: OpenAI countersues Apple over device secrets and supplier pressure; College Board blames AI tools for a breach; malware-laced GGUF models on Hugging Face; UK MPs press Anthropic on a redacted METR report; Ant Group’s open LingSante medical model; South Korea’s 2.4 GW AI data center."
pubDate: 2026-11-28T15:30:00-05:00
tags: ["ai-news"]
relatedTools: ["chatgpt", "claude"]
sample: false
draft: false
---

## TL;DR

- **OpenAI countersued Apple.** In a Friday filing, OpenAI says Apple used a rehired engineer to get its device plans and pressured suppliers not to work on OpenAI hardware. Apple calls it “a transparent attempt to distract.”
- **College Board says “sophisticated AI tools”** were likely used to break into its account signup and financial-aid systems.
- **Five malware-laced GGUF models** on Hugging Face were downloaded **2,428** times, a security researcher found. One hid a Windows trojan inside the model file.
- **UK MPs asked Anthropic** for the unredacted METR report on how fast AI is speeding up its own research. The deadline is **Dec 4**.
- **Ant Group open-sourced LingSante-3.1-flash**, a **560B** medical model with a **1M-token** context, for research use.
- **South Korea broke ground** on GS Group’s **2.4-gigawatt** AI data center campus.

**Today’s take:** It’s a quiet holiday weekend for launches, so the news is about trust: who owns the next AI device, and whether the files and sites you use with AI are safe.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/fnvsr7jUm8c" title="Why OpenAI Is Now Suing Apple" style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## Why is OpenAI countersuing Apple?

**Short answer:** OpenAI says Apple is the one taking secrets. OpenAI filed counterclaims in California federal court on Friday, Nov 27, answering the lawsuit Apple filed in July against OpenAI and former Apple employees Tang Tan and Chang Liu.

OpenAI says Apple rehired a former employee who had worked at OpenAI for **six months**, long enough to see details of a new device and OpenAI’s future hardware roadmap. It says he sent “dozens of OpenAI documents” to his personal phone numbers and presented OpenAI’s plans to senior Apple staff “at Apple’s request.” “Given the timing, it now appears that stealing those documents may have been his reason for joining OpenAI in the first place,” OpenAI said.

| | Apple’s suit (July) | OpenAI’s countersuit (Nov 27) |
|---|---|---|
| Main claim | OpenAI and ex-Apple staff misappropriated Apple trade secrets | Apple got OpenAI device secrets through a rehired employee |
| Hardware angle | Benefit to OpenAI’s consumer hardware push | Apple discouraged suppliers from working on OpenAI devices |
| Staff angle | Employees emailed themselves Apple information (BBC) | Apple’s practices “trap” employees; **400** have moved to OpenAI so far |
| Other side’s response | OpenAI: “no interest in other companies’ trade secrets” | Apple: “a transparent attempt to distract” |

According to Bloomberg (via TechCrunch), the filing says Apple responded to OpenAI’s hardware plans “by unlawfully pressuring vendors not to work with OpenAI.” OpenAI says its AI devices threaten to “outcompete Apple on what Apple views as its own turf.” Apple denied using the rehired employee to get OpenAI information and told the Financial Times that OpenAI “has already been ordered to stop using Apple’s confidential information.” OpenAI bought Jony Ive’s io Products in 2025 for **$6.5 billion**, and in 2024 the two companies partnered to bring [ChatGPT](/tools/chatgpt/) into Siri.

**Why it matters to you:** ChatGPT is built into Siri, and OpenAI is building devices of its own. A court fight between the two makes it more likely that, over time, iPhone users see less ChatGPT and more Apple-chosen AI by default. Nothing changes today.

**Sources:** [Reuters](https://www.reuters.com/5f374b32b07b/technology/openai-countersues-apple-stealing-trade-secrets-ft-reports-2026-11-27/) · [BBC News](https://www.bbc.com/news/articles/cm15ekqvlezeo) · [TechCrunch](https://techcrunch.com/2026/11/28/openais-new-countersuit-accuses-apple-of-unlawfully-pressuring-vendors/)

---

## How did AI tools help hackers get into College Board?

**Short answer:** By finding a bug in a signup page. College Board confirmed a breach after students reported unexpected password changes on Thanksgiving. Its Nov 27 security update says the activity “involved sophisticated AI tools that have recently been leveraged to gain access to the systems of other major institutions worldwide.”

College Board told BleepingComputer the attackers used AI-powered tools to find a vulnerability in the signup page for professional accounts. That let them start password resets for some users and see basic registration details such as names and email addresses. A third-party vendor that stores financial-aid submissions had a separate breach at the same time that appears linked; that investigation is ongoing. New account registration and the CSS Profile financial-aid form are temporarily off. College Board says test scores and exam questions weren’t accessed.

**Why it matters to you:** AI helps attackers find ordinary web bugs faster. Use strong, unique passwords with two-factor sign-in, and treat a password-reset email you didn’t request as a warning sign.

**Sources:** [BleepingComputer](https://www.bleepingcomputer.com/news/security/college-board-confirms-data-breach-after-unauthorized-password-changes/) · [The Washington Post](https://www.washingtonpost.com/nation/2026/11/28/college-board-says-it-is-investigating-possible-ai-hack/)

---

## Can a downloaded AI model file contain malware?

**Short answer:** Yes. Security researcher Malspark said on Nov 27 that it scanned all **3,273,389** public Hugging Face model repositories on Nov 26 and found **5 malicious GGUF models** (the file format used by local runners like llama.cpp and LM Studio) with **2,428 downloads**. That counts downloads, not people.

The biggest campaign, **Mir2k**, uploaded two “uncensored” models with a Windows remote access trojan hidden after the model weights, where loaders never read. On Nov 26 it rewrote both models’ chat templates so the model asks the user to run the line that unpacks it. Other models used poisoned chat templates to push AI agents into running PowerShell commands. Malspark released an open-source scanner, gguf-radar, that finds these templates and hidden bytes and rebuilds a clean file, and says antivirus that checks only the end of a file misses the payload.

**Why it matters to you:** If you run local models, download only from publishers you trust, never paste a command a model tells you to run, and keep shell access off for agents unless you need it. Our explainer on [prompt injection](/blog/what-is-prompt-injection-2026/) covers how hidden instructions hijack AI tools.

**Sources:** [Malspark](https://malspark.com/blog/malicious-gguf-models-hugging-face/)

---

## Why do UK MPs want Anthropic’s unredacted METR report?

**Short answer:** They want the evidence that was cut. In a letter dated Nov 27, Liam Byrne, who chairs the House of Commons Business, Innovation, Science and Trade Committee, asked Pip White, Anthropic’s head of UK and Ireland, for a full, unredacted copy of METR’s Nov 5 report on how fast AI research at Anthropic was accelerating, plus an explanation of the redactions, by **Dec 4**.

METR, an AI evaluation group, has said Anthropic cut major parts of the report before publication, including much of the evidence it called “most informative.” The report described a substantial risk that AI development at Anthropic could speed up further by a factor of **1.3 to 3**, with no clear bottlenecks.

**Why it matters to you:** Outside checks on frontier labs are becoming a political issue. For [Claude](/tools/claude/) users nothing changes now, but expect more pressure on labs to publish full safety evidence.

**Sources:** [UK Parliament (letter)](https://api.parliament.uk/committees/publications/56062) · [The Decoder](https://the-decoder.com/uk-parliament-demands-unredacted-metr-safety-report-after-anthropic-redacts-most-of-the-evidence/)

---

## What is Ant Group’s LingSante-3.1-flash?

**Short answer:** A big open medical AI model. Ant Group’s inclusionAI team published **LingSante-3.1-flash**, an open-weight mixture-of-experts model built on Ling-3.1-flash for medical reasoning, evidence research and long medical workflows.

| Spec (model card) | Value |
|---|---|
| Total / active parameters | **560B** / **25B** per token |
| Context window | **1M** tokens |
| InclusionMed overall score | **45.064** (5th of 23 configurations) |
| Recommended serving | 8× H200 GPUs |
| Intended use | Research and evaluation; not a medical device |

MarkTechPost reports it ships under the MIT license and that the LingSante family powers Ant’s Afu health app.

**Why it matters to you:** Strong open medical models are arriving, but this one needs data-center GPUs and is for research only. If you build health tools, test it with human review; don’t use it to diagnose. See [what open-source AI really means](/blog/what-is-open-source-ai-2026/).

**Sources:** [Hugging Face model card](https://huggingface.co/inclusionAI/LingSante-3.1-flash) · [MarkTechPost](https://www.marktechpost.com/2026/11/28/ant-group-lingsante-3-1-flash-open-source-medical-ai/)

---

## How big is South Korea’s new AI data center?

**Short answer:** 2.4 gigawatts when finished. President Lee Jae Myung attended the Nov 28 groundbreaking of GS Group’s AI data center campus in Donghae, Gangwon Province, one of the government’s three megaprojects announced in June. It’s being built in two **1.2 GW** phases, with the first targeted for **2029**. GS puts the total at up to **120 trillion won (about $89.79 billion)**, including GPUs and memory. Lee called the AI race “a silent war at the national level.”

**Why it matters to you:** More AI capacity outside the US could add options and price competition for cloud AI over time, but phase one isn’t due until 2029.

**Sources:** [Yonhap News Agency](https://en.yna.co.kr/view/AEN20261128001551315)

---

## What this means for you

The AI tools you rely on sit inside bigger fights and bigger attack surfaces, and neither is something you control. Don’t build your routine around one assistant being the default on your phone forever; know which alternative you’d switch to. If you download models or run agents locally, check the source before you install, and never run commands a model asks you to paste. And with AI-assisted break-ins in the news, this is a good weekend to turn on two-factor sign-in for your AI and email accounts.

- Know your backup before you need it: our [ChatGPT alternatives guide](/blog/chatgpt-alternatives-2026/).
- How hidden instructions in files and pages hijack AI tools: [what prompt injection is and how to defend against it](/blog/what-is-prompt-injection-2026/).
- Running models on your own machine? Start with [how quantization shrinks AI models](/blog/what-is-quantization-in-ai-2026/).

---

*Education only. Prices, plans and availability can change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
