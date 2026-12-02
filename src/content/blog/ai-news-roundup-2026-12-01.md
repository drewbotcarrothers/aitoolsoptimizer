---
title: "AI News Roundup – December 1, 2026"
description: "Today’s AI news: Amazon releases Ergo, an open-weights coding model at $1/$3 per million tokens; UK AISI says GPT-6.2 Astra solved its hardest cyber range; OpenAI’s Daybreak cyber models land on Bedrock; AWS adds AI spending limits; Anthropic’s lattice research; Nvidia GPU tracking; ChatGPT College Planner."
pubDate: 2026-12-01T15:40:00-05:00
tags: ["ai-news"]
relatedTools: ["claude-code", "openai-codex", "chatgpt"]
sample: false
draft: false
---

## TL;DR

- **Amazon released Ergo**, an open-weights model for coding and agents with **1.1 trillion** parameters (**55B** active), priced at **$1 in / $3 out** per million tokens on Amazon Bedrock.
- **The UK’s AI Security Institute said GPT-6.2 Astra solved “Zero Energy,”** its hardest cyber range, in all 12 runs, with safeguards switched off. Fastest solve: **5 hours 18 minutes, about $50**.
- **OpenAI’s Daybreak cyber models are now on Amazon Bedrock** for eligible customers, with up to **$25 million** in OpenAI-funded AWS credits.
- **AWS previewed Bedrock Gateway**, which sets dollar spending limits per user or team, plus smart model routing and Greenlight rules for agents.
- **Anthropic published lattice-cryptography research**; Cloudflare and the UK’s NCSC say post-quantum encryption is still safe.
- **Nvidia will require GPU location verification** for non-US neocloud providers.
- **ChatGPT’s College Planner** is now available to all eligible US users.

**Today’s take:** re:Invent day two was about price and control. Amazon wants to be the cheap, open option for coding agents, and the same day a government lab showed how much the top closed models can do.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/76bpZW6GZpA" title="Amazon Ergo Coding Model: $1 per Million Tokens" style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## What is Amazon Ergo?

**Short answer:** Amazon’s first open-weights frontier model, built for coding and agent work. Amazon Frontier Model Research introduced **Ergo** at re:Invent on Dec 1. It’s a mixture-of-experts model with **1.1 trillion** total parameters, of which **55 billion** are used per token, a **1 million**-token context window and up to **128K** output tokens. The weights are free under the **Amazon Ergo Open-Weights License**, which allows running, fine-tuning, modifying, redistributing and commercial use, subject to an acceptable use policy.

| Ergo at a glance | Amazon’s figures |
|---|---|
| Price on Amazon Bedrock | **$1** input · **$0.03** cached input · **$3** output (per 1M tokens) |
| Speed on Bedrock (Trainium3) | **400+** output tokens/sec; Turbo mode **2,200**/sec (limited preview, price TBA) |
| Size | **1.1T** total, **55B** active per token |
| Context / max output | **1M** / **128K** tokens |
| Where it runs | Bedrock (zero data retention), SageMaker AI, your own hardware via SGLang or vLLM |
| Coding tools | Works with Claude Code, Codex, OpenCode and Kiro |

| Benchmark (Amazon’s runs) | Ergo | Kimi K3.1 Pro | Opus 5.5 | GPT-6 Astra |
|---|---|---|---|---|
| DeepSWE pass@1 | 74.2 | **77.9** | 71.3 | 71.2 |
| AI SWE (Amazon internal, held out) | 65.4 | 58.6 | **85.3** | 80.8 |
| Cost per AI SWE task | **$1.41** | $1.58 | – | – |
| Minutes per AI SWE task | **14.3** | 21.7 | – | – |

Amazon says Ergo ranks first among U.S. open-weights models on all seven coding benchmarks it reports. On its own held-out tasks, Ergo trails the current closed leaders (Opus 5.5 and GPT-6 Astra) but beats the previous generation, GPT-5.5 and Opus 4.8. These are vendor numbers and haven’t been independently reproduced.

**Why it matters to you:** If you run coding agents on a pay-per-token API, Ergo is a new low-cost option you can also host yourself. Try it on a real task from your own work and compare the cost per finished task, not just the per-token price, against what you use now in [Claude Code](/tools/claude-code/) or [Codex](/tools/openai-codex/).

**Sources:** [About Amazon: Introducing Amazon Ergo](https://www.aboutamazon.com/amazon-ergo) · [AWS News Blog](https://aws.amazon.com/blogs/aws/aws-builds-for-more-ambitious-agents/) · [Axios](https://www.axios.com/2026/12/01/amazon-ai-price-wars-ergo-open-weight-model)

---

## What did the UK’s AI Security Institute find about GPT-6.2 Astra?

**Short answer:** That it could break into a well-defended simulated company network on its own. AISI’s **Zero Energy** range, built with the National Cyber Security Centre, has strong security controls and **no planted route in**. **GPT-6.2 Astra** solved it in **all 12** runs and **GPT-6 Astra** in **11** (the 12th ended early because of unrelated infrastructure issues). **GPT-5.6 Sol** failed every attempt. GPT-6.2 Astra’s fastest solve took **5 hours 18 minutes** and cost an estimated **$50**; its median cost per solve was **$168**, versus **$429** for GPT-6 Astra. AISI says both models carried out original, experimental security research, which it hadn’t seen before.

The models were tested **with their cyber safeguards disabled**, so AISI says the results don’t reflect public deployment. OpenAI told the Guardian that AISI tested a pre-deployment version and that it launched with tighter safeguards. The NCSC says this isn’t proof AI can reliably compromise any hardened organization, but that the latest models could likely compromise a share of UK business networks, and it urges organizations to reassess their defenses now.

**Why it matters to you:** If you run a business network, the NCSC’s advice applies now: disconnect systems that don’t need the internet, take legacy systems offline and run incident-response drills.

**Sources:** [AISI](https://www.aisi.gov.uk/blog/gpt-6-astra-and-gpt-6-2-astra-solve-zero-energy-our-hardest-cyber-range-to-date) · [NCSC](https://www.ncsc.gov.uk/blogs/major-step-change-in-ais-offensive-cyber-capability-demands-response) · [The Guardian](https://www.theguardian.com/technology/2026/dec/01/openai-frontier-model-cracks-uk-most-sophisticated-cyber-test-five-hours)

---

## Which OpenAI cyber models are now on Amazon Bedrock?

**Short answer:** Daybreak Red: **GPT-6 Cyber** and Daybreak Blue: **GPT-6 Sol** and **GPT-6 Luna**, for eligible customers enrolled in OpenAI’s Daybreak program. AWS says GPT-6 Cyber scores **48.5%** on ExploitGym, up from **32.1%** for GPT-5.6 Cyber; **GPT-6.2 Cyber** is coming soon. OpenAI is offering up to **$25 million** in OpenAI-funded AWS credits to eligible customers in essential-services industries, **$50,000** each, expiring **March 31, 2027**. Amazon Bedrock Managed Agents for OpenAI is also in public preview.

**Why it matters to you:** Security teams already on AWS can apply for Daybreak and test these models without a separate OpenAI contract. Check eligibility before the credits run out.

**Sources:** [OpenAI](https://openai.com/index/openai-aws-reinvent-2026/) · [AWS What’s New](https://aws.amazon.com/about-aws/whats-new/2026/12/openai-daybreak-red-6-cyber-blue-6-sol-luna-on-amazon-bedrock/)

---

## How will Bedrock Gateway cap AI spending?

**Short answer:** With hard dollar limits. In gated preview, **Amazon Bedrock Gateway** lets companies set a spending limit for each user, group or IAM role. Once a limit is hit, requests stop before they reach a model, every change is logged in CloudTrail, and each response shows the budget left. **Smart routing**, also in gated preview, sends harder requests to larger models and simpler ones to cheaper models in the same family. AWS also previewed **Greenlight**, which turns rules written in plain language into fixed rules that agents must follow.

**Why it matters to you:** If your team’s AI bill is hard to predict, per-person caps and routing are worth asking your AWS account team about. Whatever platform you use, set a budget cap before you give agents wider access.

**Sources:** [About Amazon: re:Invent 2026 news](https://www.aboutamazon.com/news/aws/aws-re-invent-2026-ai-news-updates)

---

## Did Anthropic’s AI break post-quantum encryption?

**Short answer:** No. On Nov 30 Anthropic published four math papers on lattice cryptography, the math behind the **ML-KEM** and **ML-DSA** post-quantum standards. Anthropic says an unreleased Claude model found an algorithm that “in theory” attacks those problems, but when it tested whether it could threaten widely used systems, “it could not.” It added that the results “lower our long-term confidence in structured lattices,” and it recommends continuing the move to post-quantum encryption. Cloudflare calls the work purely theoretical, saying it would need a quantum computer with billions of logical qubits. The NCSC says its guidance is unchanged.

**Why it matters to you:** Your encrypted data and connections are not at new risk today. Keep updating apps and systems so they use post-quantum encryption.

**Sources:** [BBC](https://www.bbc.com/news/articles/c6y80vl349zko) · [Cloudflare](https://blog.cloudflare.com/pq-is-still-safe/) · [NCSC statement](https://www.ncsc.gov.uk/news/ncsc-statement-on-recent-post-quantum-cryptography-research)

---

## Why is Nvidia tracking where its GPUs are?

**Short answer:** To fight chip smuggling. Nvidia says it will require **Fleet Intelligence**, a tool that verifies the identity and location of its products for US export audits, for **non-US neocloud providers**. The tool already covers over **100,000** data-center GPUs. Nvidia is also applying the US Commerce Department’s new remote-access rules worldwide and creating a chief compliance officer role.

**Why it matters to you:** If you rent GPUs from a smaller cloud outside the US, expect more compliance checks from your provider.

**Sources:** [NVIDIA Newsroom](https://nvidianews.nvidia.com/news/nvidia-announces-expanded-national-security-and-export-controls-compliance-programs) · [TechCrunch](https://techcrunch.com/2026/11/30/nvidia-tightens-chip-controls-with-new-hires-and-tracking-requirements/)

---

## What is ChatGPT’s College Planner?

**Short answer:** A tool that turns college applications into a plan. OpenAI says **College Planner** is now available to all eligible [ChatGPT](/tools/chatgpt/) users in the US. It organizes application requirements, deadlines, and financial-aid and scholarship steps in a plan you can return to. It focuses first on students in grades 10–12 planning for a four-year college.

**Why it matters to you:** US students and parents can ask ChatGPT to organize their applications, but should confirm every deadline on the school’s own site.

**Sources:** [OpenAI](https://openai.com/index/teens-learn-and-plan/) · [OpenAI Help Center](https://help.openai.com/en/articles/20001603-using-college-planner-in-chatgpt) · [The Verge](https://www.theverge.com/ai-artificial-intelligence/1048160/chatgpts-college-planning-tool-is-now-available-to-teens)

---

## What this means for you

The cost of capable AI keeps falling, and so does the cost of attacking with it. If you pay for coding agents, run a short trial of a cheaper model on your own tasks before your next renewal, and put a hard spending cap in place before you give any agent more freedom. If you look after a network, treat today’s cyber results as a reason to finish the security clean-up you’ve been putting off.

- Learn how to judge an open model’s terms with our [open-source AI explainer](/blog/what-is-open-source-ai-2026/).
- Set limits before an agent runs up a bill with [what an AI agent budget cap is](/blog/what-is-ai-agent-budget-cap-2026/).
- Compare coding agents side by side in our [best AI coding assistants guide](/blog/best-ai-coding-assistants-2026/).

---

*Education only. Prices, plans and availability can change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
