titre: Turn your CV into a personal portfolio
resume: Ask Claude for an animated portfolio website based on your CV, without writing a line of code.
parcours: cv
---
Your CV tells recruiters what you have done. A portfolio shows them **who you are, what you can do and which projects you have worked on**.

## What your portfolio can include
- **Introduction**: name, job title, availability
- **Skills**: animated indicators and technologies
- **Experience**: positions, companies and dates on a timeline
- **Projects**: descriptions and technologies used
- **Education and languages**
- **Contact**

This method is useful for students, recent graduates, freelancers, developers, designers, consultants and anyone who wants a stronger online presence.

## Create your website
1. Prepare your **CV as a PDF**, as complete and precise as possible.
2. Open [Claude](https://claude.ai), start a conversation and upload your CV.
3. Copy and paste the prompt below.
4. Open the HTML file you get in your browser.

```
I am uploading my CV.
Read it in full and create a fully animated, single-page personal portfolio website for me, as one standalone HTML file, using all the information in my CV.
Write the website in the language of my CV.

## Design and theme
Create a light, modern and elegant look.
Do NOT use a dark or austere design.
The background must be bright, airy and professional, with subtle gradients.
You are free to choose a modern, harmonious colour palette.
Do NOT limit yourself to predefined colours.
Use a balanced mix of 2 to 3 main colours and 1 to 2 accent colours.
Favour soft, pastel or slightly vibrant tones, depending on the overall harmony of the design.
Ensure good readability and accessibility.
Add a live particle animation with floating dots and thin connecting lines, using colours that complement the chosen palette.
Use the following Google Fonts:
- Syne for headings
- DM Sans for body text
Create a custom animated cursor made of a small glowing dot and a larger ring that follows it.
The glow must match the colours of the chosen theme.
Add a subtle noise texture for depth.
It must stay very light and elegant.
Create a minimalist custom scrollbar that matches the chosen theme.

## Loading screen
Create a full-screen loading screen showing my initials.
Add an animated progress bar with a gradient suited to the chosen palette.
The loading screen must fade out after about 2 seconds.

## Navigation
Create a fixed navigation bar with a light frosted-glass (glassmorphism) effect.
Use a slight blur and a subtle shadow to keep a clean, modern look.
Animate the navigation bar so that it slides down when the page loads.
Show my name as the logo on the left.
Place the navigation links on the right.
Add a smooth underline animation when hovering over the navigation links.
Enable smooth scrolling between sections.

## Hero section
Create a two-column hero section.
### Left column
Add an availability indicator as a modern, discreet badge.
Show my name in a large, elegant format with an animated light gradient based on the chosen palette.
Show my job title below my name.
Add two call-to-action buttons with a modern, soft, slightly rounded style.
### Right column
Create a floating 3D card with my initials, my professional role and 3 key statistics taken from my CV.
Add a slow, continuous rotation animation.
The animation must stay elegant and subtle, without being distracting.
Add a soft glowing orb behind the card using the accent colours of the theme.
Add a subtle dotted ring around the avatar, matching the selected palette.

## Skills section
Create animated skill bars that fill up when the section enters the visible area of the screen.
Use IntersectionObserver so that the animation starts only when the skills become visible.
Extract all relevant skills and proficiency levels from my CV.
After each skill bar fills up, add a subtle light sweep using the accent colour of the theme.
Create a technology cloud with the technologies mentioned in my CV.
Make the technologies rise slightly when the user hovers over them.

## Experience section
Create a vertical timeline with an elegant border using a gradient based on the selected theme.
Create a card for each professional experience.
Each card must appear gradually as the user scrolls down the page.
Add a slight lift and a soft theme-based glow on hover.
Extract all relevant professional experience from my CV, including:
- Job title
- Company
- Dates
- Location
- Description

Add badges or tags highlighting the important points, using soft colours from the selected theme.

## Projects section
Create a responsive project grid.
Use 3 columns on desktop, 2 columns on tablet and 1 column on mobile.
Each project card must include:
- Project name
- Description
- Technologies used
- A small icon or visual element

Extract all relevant projects from my CV.
Add elegant hover effects.
When the user hovers over a project card, lift it gently and create a subtle gradient sweep along its top border using the colours of the selected theme.

## Education and languages
Create clean, minimalist cards for my academic background.
Clearly show:
- Degree
- Institution
- Average or score when available

Show my level in each language as animated badges with a soft style based on the selected theme.

## Contact section
Create a two-column contact section.
### Left column
Create cards with my contact details:
- Email
- Phone
- Location
- Availability

Add a smooth shift to the right when the user hovers over the contact cards.
### Right column
Create an animated avatar showing my initials.
Add 3 concentric rings that gradually expand with a soft glow based on the colours of the selected theme.

## Required animations
Include all of the following animations:
- Loading screen fading out when the page loads
- Custom glowing cursor with a following ring
- Live connected particle background using the colours of the selected theme
- Light gradient animation on the name in the hero section
- Floating 3D card with slow, continuous rotation
- Scroll reveal animations: fade up, slide left, slide right
Skill bars must animate only when they enter the visible area of the screen.
Add a continuously scrolling marquee for companies or clients if there are any in my CV.
Add the gradient sweep along the top border of the project cards on hover.
Add the animated concentric rings in the Contact section.

## Technical requirements
Use only native HTML, CSS and JavaScript.
Do not use any framework.
Do not use any external JavaScript library.
All animations must use CSS keyframes and native JavaScript.
The website must be fully responsive.
On mobile devices, multi-column layouts must automatically switch to a single column.
Everything must be contained in a single standalone .html file.
The final file must open directly in any modern browser.

## Content accuracy
Use the information in my CV as the reference.
Do not invent any professional experience, project, qualification, company, skill, achievement, statistic or contact detail.
If a piece of information is not in my CV, do not invent it.
Adapt the layout to the amount of information available.
Do not create empty sections just to fill space.
The final result must feel like a premium personal portfolio designed specifically around my professional profile, not a generic template.
Return the complete, standalone HTML file.
```

## Customise the result
The first version is a starting point. Continue the conversation and ask for specific changes: colours, animations, typography, order of sections, mobile display.

## Check before you share
> Your CV remains the source of truth. If something is not in it, it is better to leave it out than to let AI invent it.

- Check your name, job title, dates, companies, projects and statistics.
- Check your contact details.
- Test every link and button, on desktop and mobile.
- Make sure the animations do not get in the way of reading.
- Open the file in another browser.

[Prepare my CV first](/cv-ats)
