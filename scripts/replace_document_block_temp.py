from pathlib import Path
p = Path('application/views/student/student-form.php')
s = p.read_text(encoding='utf-8')
start = s.index('                        <div class="row application-documents-grid">')
end = s.rfind('                      </div>', start, s.index('<div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" ><hr>', start))
s = s[:start] + '                        <div class="row application-documents-grid" id="configured-documents"></div>' + s[end:]
p.write_text(s, encoding='utf-8')
