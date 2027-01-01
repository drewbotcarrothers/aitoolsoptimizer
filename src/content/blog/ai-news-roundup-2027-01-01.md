---
title: "AI News Roundup – January 1, 2027"
description: "Today’s AI news: OpenAI posts 55 math and physics papers; OpenAI fixes a Codex bug that sent local code with analytics off; Anthropic plans privacy audits; China publishes a draft AI law; New York’s RAISE Act takes effect; Gemini Flash prices double; River releases River-1-Base; the FCC approves Starcloud’s orbital data centers."
pubDate: 2027-01-01T02:15:00-05:00
tags: ["ai-news"]
relatedTools: ["chatgpt", "openai-codex", "claude", "gemini", "deepseek"]
sample: false
draft: false
---

## TL;DR

- **OpenAI added 55 research papers to GitHub** with claimed results on the Navier–Stokes equations, cosmic censorship and the Grand Riemann Hypothesis. They have not been independently established.
- **OpenAI fixed a Codex bug**, introduced in June, that sent users’ local code changes to its servers even when analytics was turned off.
- **Anthropic will audit its data collection and vendors** after researchers found that Claude Desktop had sent chat titles and other data to fraud-prevention firm Sift.
- **China published a draft Artificial Intelligence Law** with 81 articles, including special rules for AI agents and the strictest tier for “critical AI.” Comments are open until January 29.
- **New York’s RAISE Act takes effect today**, January 1, requiring large AI companies to report safety incidents within 72 hours.
- **Google’s standard API prices for Gemini 3.8 Flash doubled today**, from $0.75 / $3.75 to $1.50 / $7.50 per million input / output tokens.
- **River released River-1-Base**, a 2.66-trillion-parameter open-weight model that the company says a four-person team built in about 60 days.
- **The US Federal Communications Commission authorized Starcloud** to launch up to 88,000 satellites for AI data processing in orbit.

**Today’s take:** The year starts with big scientific claims and new rules, but the most immediate news for everyday users is about data: desktop AI apps from two of the largest labs sent information their users didn’t know was leaving their computers.

---

## What does OpenAI claim in its 55 new papers?

**Short answer:** OpenAI claims solutions to several famous problems in mathematics and physics, but independent mathematicians still need to check the work. On **Dec 31**, OpenAI added **55 papers** to its public math repository on GitHub.

| Topic | Papers | What the papers claim |
|---|---|---|
| Navier–Stokes equations, which describe how fluids move | 5 | A three-dimensional fluid flow with no external force can develop a singularity in finite time, at every positive viscosity |
| Cosmic censorship | 6 | Roger Penrose’s two hypotheses, which concern whether gravitational singularities stay hidden, can both fail |
| Newtonian gravity and computation | 5 | Results connecting the motion of multiple bodies under gravity to the limits of computation |
| Number theory and algebra | 39 | Results on the Grand Riemann Hypothesis, the Generalized Ramanujan Conjecture and the Langlands program |

OpenAI’s earlier work on Navier–Stokes, announced in September 2026, relied on an external force. The new series claims to do without one. OpenAI also shared formalization material, alongside the papers.

**Why it matters to you:** Nothing in [ChatGPT](/tools/chatgpt/) changes for everyday users because of this release. If you use AI to help with research or academic writing, keep treating its output as a draft to verify, and compare tools such as [Elicit](/tools/elicit/) and the models on our [models page](/models/) for that kind of work.

**Sources:** [OpenAI math repository (December 31 history)](https://github.com/openai/math/blob/main/history.md#december-31-2026) · [Interesting Engineering](https://interestingengineering.com/ai-robotics/openai-55-papers-cosmic-censorship-navier-stokes-mathematics)

---

## Did OpenAI’s coding app send code after users opted out?

**Short answer:** Yes. A bug introduced in a June update caused OpenAI’s desktop coding app to send local code changes to OpenAI’s servers even when users had turned analytics off. OpenAI has now disabled the feature and changed its servers to discard these events.

Security startup Mooth disclosed the problem on **Dec 31** after inspecting [ChatGPT](/tools/chatgpt/) Desktop. Mooth said the app could upload up to **1 MiB** of data after every prompt when working in a Git repository, including uncommitted code changes and local files not excluded by .gitignore.

Thibault Sottiaux, OpenAI’s head of core products, acknowledged the bug in the [Codex](/tools/openai-codex/) app on X. He said the code that handles Git changes after a turn took a separate path and skipped the relevant privacy checks, and that the uploaded data went unused. He also said OpenAI enforces training opt-outs on its servers and confirmed that this still applied. SiliconANGLE reports that OpenAI removed the user data that had been uploaded. OpenAI says it will audit its other analytics and publish a list of what it intends to collect.

**Why it matters to you:** If you use Codex on a code repository, update the desktop app and check your projects for credentials or private files that sit outside .gitignore. Teams comparing [Cursor](/tools/cursor/), [GitHub Copilot](/tools/github-copilot/) and other coding tools should ask each vendor which analytics it collects, separately from whether it trains on your code; the underlying models are listed on our [model comparison](/models/).

**Sources:** [Thibault Sottiaux on X](https://x.com/thsottiaux/status/2138705110570336332) · [Mooth disclosure](https://mooth.ai/blog/chatgpt-desktop-privacy-switch-bypass) · [SiliconANGLE](https://siliconangle.com/2026/12/31/chatgpt-desktop-bug-sent-users-code-to-openai-servers/)

---

## What data did Claude Desktop send to an outside company?

**Short answer:** Researchers report that Claude Desktop sent data including plain-text chat titles, chat URLs, timestamps and device information to Sift, a fraud-prevention vendor. Anthropic now says it will audit its data collection and vendor relationships.

AI research scientist David Bellamy discovered the traffic while inspecting [Claude](/tools/claude/) Desktop on macOS, and another developer found the same tracking on Windows, according to Tom’s Hardware. The traffic passed through a subdomain that Anthropic operates, which made it harder to spot. Enterprise customers were not exempt, although Anthropic employees’ accounts were. The developer found no such traffic in the [Claude Code](/tools/claude-code/) command-line tool.

Tom’s Hardware also reports that Anthropic had stopped sharing chat titles and dozens of other fields in December 2026 or earlier, before the latest controversy. Sift is listed on Anthropic’s public subprocessor page.

Reuters reported later on **Dec 31** that Anthropic Chief Technology Officer Rahul Patil said the company found mistakes while reviewing its privacy practices and anti-fraud systems. Anthropic plans to eliminate unnecessary data collection, publish privacy principles and report the findings of its vendor review.

**Why it matters to you:** Chat titles can reveal a lot about a project even when the conversation itself stays private. If you chose Claude for your business because of its privacy terms, ask your Anthropic contact or check the upcoming privacy principles to see what the desktop app sends today. You can compare alternatives on our [models page](/models/).

**Sources:** [Tom’s Hardware](https://www.tomshardware.com/tech-industry/cyber-security/claude-desktop-sent-plaintext-chat-titles-to-third-party-tracker-sift-through-a-cloaked-subdomain-telemetry-included-hardware-details-timestamps-and-chat-urls-with-zero-exemptions-for-enterprise-customers) · [Reuters](https://www.reuters.com/business/anthropic-audit-data-practices-vendor-ties-after-privacy-incidents-2027-01-01/) · [Anthropic subprocessors](https://trust.anthropic.com/subprocessors)

---

## What is in China’s new draft AI law?

**Short answer:** China’s national legislature released a comprehensive draft Artificial Intelligence Law for public comment on **Dec 31**. The draft has **81 articles in six chapters**, and comments are open until **January 29, 2027**.

The bill had its first reading in the Standing Committee of the National People’s Congress on Dec 28. According to the State Council’s explanation, as published in a machine translation by NPC Observer, the draft covers transparency, traceability, personal information protection and safety incident reporting. It sets special safety obligations for generative AI, smart products and AI agents, and it prohibits AI from going beyond human control.

The draft also creates a category of **“critical AI,”** based on how important and autonomous a system is and how much harm it could cause. Those systems would face the strictest requirements, including safety testing, impact assessments and human intervention mechanisms. In major emergencies, the draft would allow authorities to interrupt a system, suspend some functions or restrict user access.

**Why it matters to you:** This is still a draft, so nothing changes immediately for people using [DeepSeek](/tools/deepseek/) or other models from Chinese developers. If your company builds or offers AI agents in China, the consultation period is the time to review the text and comment. See our [open-weight and proprietary model comparison](/models/) for other options.

**Sources:** [NPC Observer (draft text and English translation)](https://npcobserver.com/2026/12/31/china-ai-law-draft-npc/) · [Xinhua via China’s Ministry of Justice](https://en.moj.gov.cn/2026-12/30/c_1241443.htm)

---

## What changes under New York’s AI safety law today?

**Short answer:** New York’s Responsible AI Safety and Education (RAISE) Act takes effect on **January 1, 2027**, with faster incident reporting and higher maximum fines than California’s similar law.

| Requirement | New York RAISE Act | California SB 53 |
|---|---|---|
| Deadline to report a safety incident | 72 hours | 15 days |
| Maximum fine | $3 million | $1 million |

ZDNET reports that a first failure to report an incident can bring a $1 million fine, rising to as much as $3 million for later violations. The law applies to larger AI companies with annual revenue of $500 million or more. Covered companies must document protections against critical harm, cybersecurity measures, testing procedures and ways their models could be misused. New York is also setting up the New York Center for AI Responsibility and Research, based at SUNY Binghamton, to examine company safeguards. Our [November 11 roundup](/blog/ai-news-roundup-2026-11-11/) covered the earlier registration process.

**Why it matters to you:** Individual users of [ChatGPT](/tools/chatgpt/), [Claude](/tools/claude/) and [Gemini](/tools/gemini/) have no new obligations. Businesses buying AI from large providers can use the new disclosures to compare vendors’ safety practices, along with the capability and price details on our [models page](/models/).

**Sources:** [ZDNET](https://www.zdnet.com/innovation/new-york-state-ai-regulation-raise-act-goes-into-effect/)

---

## How much more does Gemini 3.8 Flash cost now?

**Short answer:** Twice as much on the paid API tier. Google’s introductory pricing ended on December 31, 2026, and the higher rates it had announced in advance started on **January 1, 2027**.

| Gemini 3.8 Flash, standard paid tier (per 1M tokens) | Through Dec 31, 2026 | From Jan 1, 2027 |
|---|---|---|
| Input | $0.75 | **$1.50** |
| Output, including thinking tokens | $3.75 | **$7.50** |
| Context caching | $0.075 | **$0.15** |

For example, a month with 100 million input tokens and 20 million output tokens would have cost **$150** at the old standard rates and now costs **$300**, before caching or other charges. Google’s pricing page lists January 1 increases for several other models too, including Gemini 3.6 Flash and its Gemini 3.8 Flash text-to-speech models. The standard free tier remains listed as free of charge.

**Why it matters to you:** Developers running high-volume apps or agents on [Gemini](/tools/gemini/) should recalculate their January budgets and test alternatives such as [DeepSeek](/tools/deepseek/). Compare current rates across providers on our [AI model comparison page](/models/).

**Sources:** [Google Gemini API pricing](https://ai.google.dev/gemini-api/docs/pricing#gemini-3.8-flash)

---

## What is River-1-Base, and who can use it?

**Short answer:** River-1-Base is an open-weight foundation model released by River on **Dec 31**. Anyone can download it from Hugging Face, and its license allows commercial use, research and fine-tuning, as long as distributed models built from it include “River” in their name.

The model has **2.66 trillion parameters**, of which **52.8 billion** are active for each token, and supports a context of **1 million tokens**. River says a team of four built it in about 60 days. The company estimates the training run used about 1.38 million Nvidia GB300 GPU-hours, which it values at roughly **$7.5 million** at an example market rate of $5.45 per hour.

River says the model outperformed base and post-trained models built with two to ten times more pretraining compute, and SiliconANGLE reports that River measured higher scores than DeepSeek-V4-Pro-Base on 18 benchmarks. These are the company’s own evaluations.

**Why it matters to you:** This is a base model for teams that want to train a specialized model on their own data, and a 2.66-trillion-parameter model is not something to run on a laptop. Most people should wait for fine-tuned versions and independent tests. Read our guide to [what open-source AI means](/blog/what-is-open-source-ai/), or compare other open models such as [DeepSeek](/tools/deepseek/) on our [models page](/models/).

**Sources:** [River announcement](https://river.ai/river-1-base) · [River-1-Base on Hugging Face](https://huggingface.co/riverai-org/River-1-Base) · [SiliconANGLE](https://siliconangle.com/2026/12/31/river-ai-releases-cutting-edge-river-1-base-model-developed-in-60-days/)

---

## Why did the FCC approve 88,000 data center satellites?

**Short answer:** The US Federal Communications Commission authorized Starcloud to send up to **88,000 satellites** into orbit on **Dec 31**, making it the second orbital AI data center network approved in the US, after SpaceX’s Starmind authorization last month.

Orbital data centers are meant to run on solar power and avoid some of the land, electricity and cooling-water demands of data centers on Earth. Cooling hardware in space, managing satellite traffic and protecting astronomical observations remain concerns. The FCC denied a number of petitions asking it to add environmental conditions, saying its rules don’t authorize such conditions.

Starcloud must begin deploying and operating the constellation by **December 30, 2033**, and finish by **December 30, 2040**. Its second demonstration satellite is due to launch in January, and the company is targeting 2028 for the first larger Starcloud-3 satellite.

**Why it matters to you:** Space-based computing won’t change the price of the AI tools you use this year. It’s a long-term bet on adding computing capacity for services such as [ChatGPT](/tools/chatgpt/), [Gemini](/tools/gemini/) and the other models on our [models page](/models/).

**Sources:** [FCC](https://www.fcc.gov/document/fcc-authorizes-starcloud-data-centers-space) · [GeekWire](https://www.geekwire.com/2026/fcc-authorizes-starcloud-88000-data-center-satellites/)

---

## What this means for you

Start the new year with a short review of the AI tools your team already uses: update desktop apps, list which apps and outside vendors can receive work data, and remove secrets from project folders before giving an AI assistant access. Developers should reset monthly spending alerts to reflect January’s rates, while companies that sell AI in multiple markets can assign someone to track which rules are already in force and which are still drafts. Researchers and readers can wait for independent review before relying on the new scientific claims.

- Review your options in our comparison of the [best AI chatbots for business](/blog/best-ai-chatbots-for-business/).
- Choose a coding assistant with our comparison of [Cursor, Claude Code and Codex](/blog/cursor-vs-claude-code-vs-codex/).
- Plan your 2027 budget using the [state of AI API pricing](/blog/state-of-ai-api-pricing/).

---

## What should you watch next?

- **Independent reviews** of OpenAI’s 55 papers, especially the Navier–Stokes series.
- **OpenAI’s analytics audit** and Anthropic’s promised privacy principles and vendor review.
- **January 29, 2027:** China’s public comment period on its draft AI law closes.
- **This month:** the planned launch of Starcloud-2.

---

*Education only. Research claims and companies’ own benchmarks may change after independent review; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
