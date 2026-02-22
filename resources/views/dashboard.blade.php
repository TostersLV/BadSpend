<x-layouts::app :title="__('Home')">
  <div class="h-full box-border flex justify-center items-start pt-10 px-4">
      <div class="w-full max-w-md">
                <div class="flex justify-center mb-4">
                    <h1 class="font-bold text-3xl md:text-4xl">Welcome to badspend!</h1>
                </div>
                <div class="mb-4">
                  Welcome to BadSpend! this is a new website to help you manage and view your spending on addicting items of your life. 
                </div>

                <div class="text-red-600">
                  Note: If you spend over 100$ on a cateogry an warning email will be sent out.
                </div>
                <div class="">

                    <div class="border-b border-slate-200">

  <button onclick="toggleAccordion(1)" class="w-full flex justify-between items-center py-5 text-zinc-50">
    <span>How does it work?</span>
    <span id="icon-1" class="text-zinc-50 transition-transform duration-300">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
        <path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
      </svg>
    </span>
  </button>
  <div id="content-1" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pb-5 text-sm text-zinc-50">
      In BadSpend you see go to <a href="/product/create"><button class="text-blue-500 hover:text-blue-700 transition-colors cursor-pointer" >Add new product</button></a> and will redirect you to the <a href="/product"><button class="text-blue-500 hover:text-blue-700 transition-colors cursor-pointer" >Products page</button></a> where you can add the sum how much you spend on it and it will track it over all.
    </div>
  </div>
</div>
 
<!-- Accordion Item 2 -->
<div class="border-b border-slate-200">
  <button onclick="toggleAccordion(2)" class="w-full flex justify-between items-center py-5 text-zinc-50">
    <span>How will BadSpend help me?</span>
    <span id="icon-2" class="text-zinc-50 transition-transform duration-300">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
        <path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
      </svg>
    </span>
  </button>
  <div id="content-2" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pb-5 text-sm text-zinc-50">
      With your own realazation and dedictaion you can help yourself! But BadSpend will be a tool in your life that will open your eyes and make you realize how much money and health you could've saved.
    </div>
  </div>
</div>
 
<!-- Accordion Item 3 -->
<div class="border-b border-slate-200">
  <button onclick="toggleAccordion(3)" class="w-full flex justify-between items-center py-5 text-zinc-50">
    <span>Does it actually help anyone?</span>
    <span id="icon-3" class="text-zinc-50 transition-transform duration-300">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
        <path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
      </svg>
    </span>
  </button>
  <div id="content-3" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pb-5 text-sm text-zinc-50">
      Yes! It does help people, since they actually see how much money they could've saved instead of wasting it on those items.
    </div>
  </div>
</div>
                </div>
            </div>
    </div>

    <script>
  function toggleAccordion(index) {
    const content = document.getElementById(`content-${index}`);
    const icon = document.getElementById(`icon-${index}`);
 
    
    const downSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
        <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
      </svg>
    `;
 
    
    const upSVG = `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
        <path fill-rule="evenodd" d="M11.78 9.78a.75.75 0 0 1-1.06 0L8 7.06 5.28 9.78a.75.75 0 0 1-1.06-1.06l3.25-3.25a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
      </svg>
    `;
 
   
    if (content.style.maxHeight && content.style.maxHeight !== '0px') {
      content.style.maxHeight = '0';
      icon.innerHTML = upSVG;
    } else {
      content.style.maxHeight = content.scrollHeight + 'px';
      icon.innerHTML = downSVG;
    }
  }
</script>
    
</x-layouts::app>
