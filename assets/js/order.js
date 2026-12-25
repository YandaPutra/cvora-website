function addRepeat(containerId, type) {
  const container=document.getElementById(containerId);
  const template=document.getElementById(type+'Template');
  container.appendChild(template.content.cloneNode(true));
}

document.addEventListener('click',(event)=>{
  if(event.target.closest('.remove-row')){
    const row=event.target.closest('.repeat-row');
    const container=row.parentElement;
    if(container.querySelectorAll('.repeat-row').length>1) row.remove();
  }
});

const preview=document.getElementById('previewData');
const templateSelect=document.getElementById('template_id');
const templatePrice=document.getElementById('templatePriceDisplay');
const summaryTemplatePrice=document.getElementById('summaryTemplatePrice');
const serviceSelect=document.getElementById('cv_type');
const servicePrice=document.getElementById('servicePrice');
const totalPrice=document.getElementById('totalPrice');
const previewTemplatePrice=document.getElementById('previewTemplatePrice');
const formatRupiah=(value)=>'Rp '+new Intl.NumberFormat('id-ID',{maximumFractionDigits:0}).format(Number(value||0));
function updateOrderPrice(){
  const selectedTemplate=templateSelect&&templateSelect.selectedOptions[0];
  const selectedService=serviceSelect&&serviceSelect.selectedOptions[0];
  const hasTemplate=selectedTemplate&&selectedTemplate.value;
  const hasService=selectedService&&selectedService.value;
  const templateAmount=hasTemplate?Number(selectedTemplate.dataset.price||0):0;
  const serviceAmount=hasService?Number(selectedService.dataset.price||0):0;
  if(templatePrice) templatePrice.textContent=hasTemplate?formatRupiah(templateAmount):'-';
  if(summaryTemplatePrice) summaryTemplatePrice.textContent=hasTemplate?formatRupiah(templateAmount):'-';
  if(servicePrice) servicePrice.textContent=hasService?formatRupiah(serviceAmount):'-';
  if(totalPrice) totalPrice.textContent=hasTemplate&&hasService?formatRupiah(templateAmount+serviceAmount):'-';
  if(previewTemplatePrice) previewTemplatePrice.textContent=hasTemplate&&hasService?formatRupiah(templateAmount+serviceAmount):'-';
}
if(templateSelect){
  templateSelect.addEventListener('change',updateOrderPrice);
}
if(serviceSelect) serviceSelect.addEventListener('change',updateOrderPrice);
updateOrderPrice();
if(preview){
  preview.addEventListener('click',()=>{
    const form=document.querySelector('form');
    if(!form.reportValidity()) return;
    document.querySelectorAll('#orderForm [data-preview]').forEach(el=>{
      const name=el.dataset.preview;
      const target=document.querySelector('[data-preview-output="'+name+'"]');
      if(target) target.textContent=el.name==='template_id'?(el.selectedOptions[0]?.textContent||'-'):(el.value||'-');
    });
    updateOrderPrice();
    const education=[...form.querySelectorAll('[name^="education["')];
    document.getElementById('previewContent').classList.remove('hidden');
    document.getElementById('previewContent').scrollIntoView({behavior:'smooth'});
  });
}
